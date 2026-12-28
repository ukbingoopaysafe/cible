<?php

namespace Tests\Feature;

use App\Enums\Department;
use App\Enums\RequestOutcome;
use App\Enums\RequestStatus;
use App\Models\AuditEvent;
use App\Models\RentalArea;
use App\Models\RentalCustomer;
use App\Models\RentalDeal;
use App\Models\RentalDealRenewal;
use App\Models\RentalRequest;
use App\Models\User;
use App\Services\DealService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RentalRenewalTest extends TestCase
{
    use RefreshDatabase;

    private function createRentalManager(): User
    {
        return User::factory()->create([
            'is_company_manager' => true,
            'is_active' => true,
        ]);
    }

    private function createClosedRentalDeal(User $owner, array $requestOverrides = [], array $dealOverrides = []): RentalDeal
    {
        $area = RentalArea::query()->firstOrCreate(
            ['governorate' => 'الجيزة', 'name' => 'الدقي'],
            ['is_active' => true],
        );

        $customer = RentalCustomer::query()->create([
            'name' => 'عميل تجديد',
            'phone_e164' => '+2010'.random_int(10000000, 99999999),
            'phone_country' => 'EG',
        ]);

        $request = RentalRequest::query()->create(array_merge([
            'service_type' => 'property',
            'area_id' => $area->id,
            'customer_id' => $customer->id,
            'owner_user_id' => $owner->id,
            'contact_party' => 'customer',
            'status' => RequestStatus::Closed,
            'outcome' => RequestOutcome::Successful,
            'rental_term' => 'monthly',
            'rental_term_count' => 1,
        ], $requestOverrides));

        return RentalDeal::query()->create(array_merge([
            'request_id' => $request->id,
            'customer_id' => $customer->id,
            'deal_date' => '2026-11-01',
            'agreed_total_value' => 15000,
            'currency' => 'EGP',
            'rental_term' => 'monthly',
            'rental_term_count' => 1,
            'payment_schedule' => 'monthly',
        ], $dealOverrides));
    }

    public function test_rental_deal_can_be_renewed_without_modifying_original_deal_or_creating_request(): void
    {
        $actor = $this->createRentalManager();
        $deal = $this->createClosedRentalDeal($actor);
        $initialRequestCount = RentalRequest::query()->count();

        $renewal = app(DealService::class)->renewRentalDeal($actor, $deal->id, [
            'renewal_date' => '2026-12-01',
            'rental_term' => 'monthly',
            'rental_term_count' => 1,
            'payment_schedule' => 'monthly',
            'agreed_total_value' => 16000,
            'currency' => 'EGP',
            'notes' => 'تجديد شهر إضافي بنفس المواصفات',
        ]);

        $this->assertSame($initialRequestCount, RentalRequest::query()->count());
        $this->assertSame('15000.00', $deal->fresh()->agreed_total_value);
        $this->assertSame('2026-11-01', $deal->fresh()->deal_date->toDateString());
        $this->assertSame($deal->id, $renewal->deal_id);
        $this->assertSame('16000.00', $renewal->agreed_total_value);
        $this->assertSame($actor->id, $renewal->created_by);

        $audit = AuditEvent::query()->where('event_key', 'deal.renewed')->first();
        $this->assertNotNull($audit);
        $this->assertSame(RentalDealRenewal::class, $audit->subject_type);
        $this->assertSame($renewal->id, $audit->subject_id);
        $this->assertSame('2026-12-01', $audit->after_values['renewal_date']);
        $this->assertArrayNotHasKey('notes', $audit->after_values);
    }

    public function test_multiple_daily_renewals_are_ordered_chronologically(): void
    {
        $actor = $this->createRentalManager();
        $deal = $this->createClosedRentalDeal($actor, [
            'rental_term' => 'daily',
            'rental_term_count' => 4,
        ], [
            'deal_date' => '2026-12-01',
            'rental_term' => 'daily',
            'rental_term_count' => 4,
            'payment_schedule' => 'daily',
            'agreed_total_value' => 4000,
        ]);

        app(DealService::class)->renewRentalDeal($actor, $deal->id, [
            'renewal_date' => '2026-12-09',
            'rental_term' => 'daily',
            'rental_term_count' => 4,
            'payment_schedule' => 'daily',
            'agreed_total_value' => 4000,
            'currency' => 'EGP',
        ]);

        app(DealService::class)->renewRentalDeal($actor, $deal->id, [
            'renewal_date' => '2026-12-05',
            'rental_term' => 'daily',
            'rental_term_count' => 2,
            'payment_schedule' => 'daily',
            'agreed_total_value' => 2000,
            'currency' => 'EGP',
        ]);

        $renewals = $deal->fresh()->renewals;
        $this->assertCount(2, $renewals);
        $this->assertSame('2026-12-05', $renewals[0]->renewal_date->toDateString());
        $this->assertSame(2, $renewals[0]->rental_term_count);
        $this->assertSame('2026-12-09', $renewals[1]->renewal_date->toDateString());
        $this->assertSame(4, $renewals[1]->rental_term_count);
    }

    public function test_payment_schedule_must_match_rental_term(): void
    {
        $actor = $this->createRentalManager();
        $deal = $this->createClosedRentalDeal($actor);

        $this->expectException(ValidationException::class);
        app(DealService::class)->renewRentalDeal($actor, $deal->id, [
            'renewal_date' => '2026-12-01',
            'rental_term' => 'daily',
            'rental_term_count' => 2,
            'payment_schedule' => 'monthly',
            'agreed_total_value' => 2000,
            'currency' => 'EGP',
        ]);
    }

    public function test_renewal_date_cannot_precede_original_deal_date(): void
    {
        $actor = $this->createRentalManager();
        $deal = $this->createClosedRentalDeal($actor, [], ['deal_date' => '2026-12-10']);

        $this->expectException(ValidationException::class);
        app(DealService::class)->renewRentalDeal($actor, $deal->id, [
            'renewal_date' => '2026-12-01',
            'rental_term' => 'monthly',
            'rental_term_count' => 1,
            'payment_schedule' => 'monthly',
            'agreed_total_value' => 15000,
            'currency' => 'EGP',
        ]);
    }

    public function test_resale_employee_cannot_renew_rental_deal(): void
    {
        $manager = $this->createRentalManager();
        $deal = $this->createClosedRentalDeal($manager);

        $resaleEmployee = User::factory()->create([
            'is_company_manager' => false,
            'is_active' => true,
        ]);
        $resaleEmployee->departmentMemberships()->create(['department' => Department::Resale->value]);

        $this->expectException(AuthorizationException::class);
        app(DealService::class)->renewRentalDeal($resaleEmployee, $deal->id, [
            'renewal_date' => '2026-12-01',
            'rental_term' => 'monthly',
            'rental_term_count' => 1,
            'payment_schedule' => 'monthly',
            'agreed_total_value' => 15000,
            'currency' => 'EGP',
        ]);
    }

    public function test_car_only_request_deal_cannot_be_renewed(): void
    {
        $actor = $this->createRentalManager();
        $deal = $this->createClosedRentalDeal($actor, ['service_type' => 'car']);

        $this->expectException(ValidationException::class);
        app(DealService::class)->renewRentalDeal($actor, $deal->id, [
            'renewal_date' => '2026-12-01',
            'rental_term' => 'daily',
            'rental_term_count' => 2,
            'payment_schedule' => 'daily',
            'agreed_total_value' => 2000,
            'currency' => 'EGP',
        ]);
    }
}
