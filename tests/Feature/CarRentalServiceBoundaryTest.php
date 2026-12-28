<?php

namespace Tests\Feature;

use App\Enums\CarRentalDriverOption;
use App\Enums\Department;
use App\Enums\RentalRequestServiceType;
use App\Models\RentalArea;
use App\Models\RentalCustomer;
use App\Models\RentalCustomerFollowUp;
use App\Models\RentalRequest;
use App\Models\User;
use App\Services\CustomerFollowUpService;
use App\Services\CustomerService;
use App\Services\DealService;
use App\Services\RecommendationService;
use App\Services\RequestService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CarRentalServiceBoundaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_car_only_request_cannot_create_property_recommendation_inspection_viewing_or_deal(): void
    {
        [$manager, $customer] = $this->context();
        $request = $this->createCarRequest($manager, $customer);
        $recommendations = app(RecommendationService::class);

        $this->assertValidationError(fn () => $recommendations->createRecommendation($manager, Department::Rental, $request->id, [
            'unit_code' => 'UNIT-901',
            'currency' => 'EGP',
        ]));

        $this->assertValidationError(fn () => $recommendations->recordInspection($manager, Department::Rental, null, [
            'field_representative_name' => 'مندوب فحص',
            'inspected_at' => now()->subMinute()->toDateTimeString(),
            'photo_match' => 'matches',
            'contact_role' => 'owner',
            'contact_name' => 'مالك الوحدة',
            'phone' => '01012345678',
            'phone_country' => 'EG',
        ], $request->id));

        $this->assertValidationError(fn () => $recommendations->scheduleViewing($manager, Department::Rental, $request->id, []));

        $this->assertValidationError(fn () => app(DealService::class)->createFromRequest(
            $manager,
            Department::Rental,
            $request->id,
            $this->dealInput(),
        ));

        $this->assertDatabaseCount('rental_recommendations', 0);
        $this->assertDatabaseCount('rental_field_inspections', 0);
        $this->assertDatabaseCount('rental_viewings', 0);
        $this->assertDatabaseCount('rental_deals', 0);
    }

    public function test_car_only_closure_does_not_create_real_estate_customer_follow_up_case(): void
    {
        [$manager, $customer] = $this->context();
        $request = $this->createCarRequest($manager, $customer);
        $requests = app(RequestService::class);
        $requests->changeCarStage($manager, $request->id, 'car_rented');
        $requests->close($manager, Department::Rental, $request->id, ['outcome' => 'successful']);

        $this->assertSame(0, RentalCustomerFollowUp::query()->where('request_id', $request->id)->count());
        $this->assertNull(app(CustomerFollowUpService::class)->createForClosedRequest($manager, Department::Rental, $request->fresh()));
    }

    public function test_property_operations_and_aftercare_stay_on_the_property_request_only(): void
    {
        [$manager, $customer] = $this->context();
        $propertyRequest = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        $carRequest = $this->createCarRequest($manager, $customer);

        $recommendation = app(RecommendationService::class)->createRecommendation($manager, Department::Rental, $propertyRequest->id, [
            'unit_code' => 'UNIT-902',
            'currency' => 'EGP',
        ]);
        $this->assertSame($propertyRequest->id, $recommendation->request_id);

        app(RequestService::class)->close($manager, Department::Rental, $propertyRequest->id, ['outcome' => 'successful']);

        $this->assertTrue(RentalCustomerFollowUp::query()->where('request_id', $propertyRequest->id)->exists());
        $this->assertSame('active', $carRequest->fresh()->status->value);
        $this->assertSame('car_intake', $carRequest->fresh()->car_stage->value);
        $this->assertFalse(RentalCustomerFollowUp::query()->where('request_id', $carRequest->id)->exists());
    }

    /** @return array{User, RentalCustomer} */
    private function context(): array
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل حد خدمة السيارة',
            'phone' => '01012345678',
            'phone_country' => 'EG',
        ]);

        return [$manager, $customer];
    }

    private function createCarRequest(User $manager, RentalCustomer $customer): RentalRequest
    {
        return app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithoutDriver->value,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
    }

    /** @return array<string, mixed> */
    private function dealInput(): array
    {
        return [
            'deal_date' => now()->toDateString(),
            'agreed_total_value' => 2500,
            'currency' => 'EGP',
            'rental_term' => 'daily',
            'rental_term_count' => 1,
            'payment_schedule' => 'daily',
        ];
    }

    private function assertValidationError(callable $operation): void
    {
        try {
            $operation();
            $this->fail('Expected the property operation to be rejected for a car-only request.');
        } catch (ValidationException $exception) {
            $this->assertNotEmpty($exception->errors());
        }
    }
}
