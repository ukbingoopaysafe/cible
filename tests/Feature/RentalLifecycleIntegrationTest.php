<?php

namespace Tests\Feature;

use App\Enums\CustomerFollowUpCategory;
use App\Enums\Department;
use App\Enums\RequestOutcome;
use App\Enums\RequestStatus;
use App\Models\RentalArea;
use App\Models\RentalBroker;
use App\Models\RentalCustomer;
use App\Models\RentalCustomerFollowUp;
use App\Models\RentalDeal;
use App\Models\RentalRecommendation;
use App\Models\RentalRequest;
use App\Models\User;
use App\Services\DealService;
use App\Services\RequestService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RentalLifecycleIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function manager(): User
    {
        return User::factory()->create([
            'is_company_manager' => true,
            'is_active' => true,
        ]);
    }

    private function area(): RentalArea
    {
        return RentalArea::query()->firstOrCreate(
            ['governorate' => 'الجيزة', 'name' => 'الدقي'],
            ['is_active' => true],
        );
    }

    public function test_close_with_deal_closes_request_creates_deal_and_starts_follow_up_atomically(): void
    {
        $actor = $this->manager();
        $area = $this->area();
        $customer = RentalCustomer::query()->create([
            'name' => 'عميل إغلاق موحد',
            'phone_e164' => '+201012345678',
            'phone_country' => 'EG',
        ]);

        $request = RentalRequest::query()->create([
            'service_type' => 'property',
            'area_id' => $area->id,
            'customer_id' => $customer->id,
            'owner_user_id' => $actor->id,
            'contact_party' => 'customer',
            'status' => RequestStatus::Active,
            'rental_term' => 'monthly',
            'rental_term_count' => 1,
        ]);

        $recommendation = RentalRecommendation::query()->create([
            'request_id' => $request->id,
            'listing_code' => '90901',
            'unit_type' => 'شقة',
            'unit_area' => 140,
            'location_description' => 'شارع مصدق - الدقي',
            'currency' => 'EGP',
            'created_by' => $actor->id,
        ]);

        $closed = app(RequestService::class)->closeWithDeal($actor, Department::Rental, $request->id, [
            'outcome' => RequestOutcome::Successful->value,
        ], [
            'deal_date' => today()->toDateString(),
            'agreed_total_value' => 18000,
            'currency' => 'EGP',
            'rental_term' => 'monthly',
            'rental_term_count' => 1,
            'payment_schedule' => 'monthly',
            'recommendation_id' => $recommendation->id,
        ]);

        $this->assertSame(RequestStatus::Closed, $closed->status);
        $this->assertSame(RequestOutcome::Successful, $closed->outcome);
        $this->assertNotNull($closed->deal);
        $this->assertSame($recommendation->id, $closed->deal->recommendation_id);
        $this->assertSame('90901', $closed->deal->unit_code);
        $this->assertSame('شقة', $closed->deal->unit_type);
        $this->assertSame('شارع مصدق - الدقي', $closed->deal->unit_location);
        $this->assertSame(today()->addMonthNoOverflow()->toDateString(), $closed->deal->effective_end_date->toDateString());

        $followUp = RentalCustomerFollowUp::query()->where('request_id', $request->id)->first();
        $this->assertNotNull($followUp);
        $this->assertSame($closed->deal->id, $followUp->deal_id);
        $this->assertSame(CustomerFollowUpCategory::Successful, $followUp->category);
    }

    public function test_close_with_deal_rolls_back_if_deal_data_is_invalid(): void
    {
        $actor = $this->manager();
        $area = $this->area();
        $customer = RentalCustomer::query()->create([
            'name' => 'عميل تراجع',
            'phone_e164' => '+201022334455',
            'phone_country' => 'EG',
        ]);

        $request = RentalRequest::query()->create([
            'service_type' => 'property',
            'area_id' => $area->id,
            'customer_id' => $customer->id,
            'owner_user_id' => $actor->id,
            'contact_party' => 'customer',
            'status' => RequestStatus::Active,
        ]);

        try {
            app(RequestService::class)->closeWithDeal($actor, Department::Rental, $request->id, [
                'outcome' => RequestOutcome::Successful->value,
            ], [
                'deal_date' => today()->toDateString(),
                'agreed_total_value' => -100, // invalid
                'currency' => 'EGP',
                'rental_term' => 'monthly',
                'rental_term_count' => 1,
                'payment_schedule' => 'monthly',
            ]);
            $this->fail('Expected ValidationException was not thrown.');
        } catch (ValidationException) {
            $this->assertSame(RequestStatus::Active, $request->fresh()->status);
            $this->assertNull(RentalDeal::query()->where('request_id', $request->id)->first());
            $this->assertNull(RentalCustomerFollowUp::query()->where('request_id', $request->id)->first());
        }
    }

    public function test_broker_only_deal_creates_follow_up_and_stores_client_nationality(): void
    {
        $actor = $this->manager();
        $area = $this->area();
        $broker = RentalBroker::query()->create([
            'name' => 'وسيط تجريبي',
        ]);

        $request = RentalRequest::query()->create([
            'service_type' => 'property',
            'area_id' => $area->id,
            'broker_id' => $broker->id,
            'client_nationality' => 'سعودي',
            'owner_user_id' => $actor->id,
            'contact_party' => 'broker',
            'status' => RequestStatus::Active,
        ]);

        $this->assertSame('سعودي', $request->fresh()->client_nationality);

        $closed = app(RequestService::class)->closeWithDeal($actor, Department::Rental, $request->id, [
            'outcome' => RequestOutcome::Successful->value,
        ], [
            'deal_date' => today()->toDateString(),
            'agreed_total_value' => 25000,
            'currency' => 'EGP',
            'rental_term' => 'monthly',
            'rental_term_count' => 2,
            'payment_schedule' => 'monthly',
        ]);

        $followUp = RentalCustomerFollowUp::query()->where('request_id', $request->id)->first();
        $this->assertNotNull($followUp);
        $this->assertNull($followUp->customer_id);
        $this->assertSame($closed->deal->id, $followUp->deal_id);
        $this->assertTrue($closed->deal->isCurrentlyInRentalPeriod());
    }

    public function test_renewal_extends_effective_end_date_and_moves_expired_deal_back_to_active(): void
    {
        $actor = $this->manager();
        $area = $this->area();
        $customer = RentalCustomer::query()->create([
            'name' => 'عميل فترة إيجار',
            'phone_e164' => '+201099887766',
            'phone_country' => 'EG',
        ]);

        $request = RentalRequest::query()->create([
            'service_type' => 'property',
            'area_id' => $area->id,
            'customer_id' => $customer->id,
            'owner_user_id' => $actor->id,
            'contact_party' => 'customer',
            'status' => RequestStatus::Closed,
            'outcome' => RequestOutcome::Successful,
        ]);

        $deal = app(DealService::class)->createFromRequest($actor, Department::Rental, $request->id, [
            'deal_date' => today()->subDays(10)->toDateString(),
            'agreed_total_value' => 4000,
            'currency' => 'EGP',
            'rental_term' => 'daily',
            'rental_term_count' => 4,
            'payment_schedule' => 'daily',
        ]);

        // Expired 6 days ago
        $this->assertFalse($deal->fresh()->isCurrentlyInRentalPeriod());

        // Gap renewal starting today for 4 more days -> back in active rental period
        app(DealService::class)->renewRentalDeal($actor, $deal->id, [
            'renewal_date' => today()->toDateString(),
            'rental_term' => 'daily',
            'rental_term_count' => 4,
            'payment_schedule' => 'daily',
            'agreed_total_value' => 4000,
            'currency' => 'EGP',
        ]);

        $fresh = $deal->fresh();
        $this->assertTrue($fresh->isCurrentlyInRentalPeriod());
        $this->assertSame(today()->addDays(4)->toDateString(), $fresh->effective_end_date->toDateString());
    }
}
