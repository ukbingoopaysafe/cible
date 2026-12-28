<?php

namespace Tests\Feature;

use App\Enums\CarRentalBudgetBasis;
use App\Enums\CarRentalDriverOption;
use App\Enums\CarRentalRequestStage;
use App\Enums\Department;
use App\Enums\RentalRequestServiceType;
use App\Models\AuditEvent;
use App\Models\RentalArea;
use App\Models\RentalCustomer;
use App\Models\RentalRequest;
use App\Models\RentalRequestCloseReason;
use App\Models\User;
use App\Services\CustomerService;
use App\Services\RequestService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CarRentalRequestWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_property_request_still_requires_real_estate_area(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);

        $this->assertValidationError(fn () => app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]), 'area_id');
    }

    public function test_rental_service_types_are_separate_and_car_requires_driver_choice(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $requestService = app(RequestService::class);

        $this->assertSame(['property', 'car'], array_map(
            static fn (RentalRequestServiceType $type): string => $type->value,
            RentalRequestServiceType::cases(),
        ));
        $this->assertSame(['with_driver', 'without_driver'], array_keys(CarRentalDriverOption::options()));

        $propertyRequest = $requestService->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        $this->assertSame(RentalRequestServiceType::Property, $propertyRequest->service_type);
        $this->assertNull($propertyRequest->car_driver_option);

        $this->assertValidationError(fn () => $requestService->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]), 'car_driver_option');
    }

    public function test_car_budget_requires_basis_when_either_amount_is_entered(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $this->assertSame(['daily', 'monthly', 'total'], array_keys(CarRentalBudgetBasis::options()));

        foreach (['car_budget_declared', 'car_budget_targeted'] as $amountField) {
            $this->assertValidationError(fn () => app(RequestService::class)->create($manager, Department::Rental, [
                'customer_id' => $customer->id,
                'service_type' => RentalRequestServiceType::Car->value,
                'car_driver_option' => CarRentalDriverOption::WithDriver->value,
                $amountField => 3000,
                'next_follow_up_at' => now()->addDay()->toDateTimeString(),
            ]), 'car_budget_basis');
        }
    }

    public function test_car_budget_accepts_egp_or_usd_and_defaults_to_egp(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $service = app(RequestService::class);
        $common = [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithDriver->value,
            'car_budget_declared' => 3000,
            'car_budget_basis' => CarRentalBudgetBasis::Monthly->value,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ];

        $defaultCurrencyRequest = $service->create($manager, Department::Rental, $common);
        $usdRequest = $service->create($manager, Department::Rental, [...$common, 'car_budget_currency' => 'USD']);
        $this->assertSame('EGP', $defaultCurrencyRequest->car_budget_currency);
        $this->assertSame('USD', $usdRequest->car_budget_currency);

        $this->assertValidationError(fn () => $service->create($manager, Department::Rental, [...$common, 'car_budget_currency' => 'EUR']), 'car_budget_currency');
    }

    public function test_car_return_date_must_not_precede_pickup_date(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);

        $this->assertValidationError(fn () => app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithoutDriver->value,
            'car_pickup_date' => '2026-12-26',
            'car_return_date' => '2026-12-25',
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]), 'car_return_date');
    }

    public function test_unchanged_car_dates_are_omitted_from_details_audit_values(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $request = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithoutDriver->value,
            'car_pickup_date' => '2026-12-30',
            'car_return_date' => '2026-12-31',
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        app(RequestService::class)->updateDetails($manager, Department::Rental, $request->id, [
            'car_pickup_date' => '2026-12-30',
            'car_return_date' => '2026-12-31',
        ]);

        $event = AuditEvent::query()
            ->where('event_key', 'request.details_updated')
            ->where('subject_type', RentalRequest::class)
            ->where('subject_id', $request->id)
            ->first();

        $auditedChanges = [
            ...($event?->before_values ?? []),
            ...($event?->after_values ?? []),
        ];

        $this->assertArrayNotHasKey('car_pickup_date', $auditedChanges);
        $this->assertArrayNotHasKey('car_return_date', $auditedChanges);

        app(RequestService::class)->updateDetails($manager, Department::Rental, $request->id, [
            'car_pickup_date' => '2026-12-29',
            'car_return_date' => '2026-12-31',
        ]);

        $changedDateEvent = AuditEvent::query()
            ->where('event_key', 'request.details_updated')
            ->where('subject_type', RentalRequest::class)
            ->where('subject_id', $request->id)
            ->latest('id')
            ->firstOrFail();

        $this->assertSame('2026-12-30', $changedDateEvent->before_values['car_pickup_date']);
        $this->assertSame('2026-12-29', $changedDateEvent->after_values['car_pickup_date']);
    }

    public function test_new_car_request_always_starts_at_intake(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $request = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_stage' => CarRentalRequestStage::Rented->value,
            'car_driver_option' => CarRentalDriverOption::WithoutDriver->value,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        $this->assertSame(CarRentalRequestStage::Intake, $request->car_stage);
    }

    public function test_property_and_car_for_one_customer_are_two_independent_requests(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $service = app(RequestService::class);
        $propertyRequest = $service->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'budget_declared' => 22000,
            'other_requirements' => 'قريب من المواصلات',
            'next_follow_up_at' => now()->addDays(2)->toDateTimeString(),
        ]);
        $carRequest = $this->createCarRequest($manager, $customer);

        $this->assertNotSame($propertyRequest->id, $carRequest->id);
        $this->assertSame($customer->id, $propertyRequest->customer_id);
        $this->assertSame($customer->id, $carRequest->customer_id);
        $this->assertSame(RentalRequestServiceType::Property, $propertyRequest->service_type);
        $this->assertSame(RentalRequestServiceType::Car, $carRequest->service_type);
        $this->assertNotNull($propertyRequest->area_id);
        $this->assertNull($carRequest->area_id);
        $this->assertNull($propertyRequest->car_stage);
        $this->assertSame('car_intake', $carRequest->car_stage->value);
        $this->assertNotSame($propertyRequest->next_follow_up_at->toDateTimeString(), $carRequest->next_follow_up_at->toDateTimeString());
        $this->assertDatabaseCount('rental_requests', 2);
    }

    public function test_active_request_cannot_change_its_service_type(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $service = app(RequestService::class);
        $request = $service->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        $this->assertValidationError(fn () => $service->updateDetails($manager, Department::Rental, $request->id, [
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithDriver->value,
        ]), 'service_type');

        $this->assertSame(RentalRequestServiceType::Property, $request->fresh()->service_type);
        $this->assertNull($request->fresh()->car_stage);
        $this->assertDatabaseCount('rental_requests', 1);

        $carRequest = $this->createCarRequest($manager, $customer);
        $this->assertValidationError(fn () => $service->updateDetails($manager, Department::Rental, $carRequest->id, [
            'service_type' => RentalRequestServiceType::Property->value,
            'area_id' => RentalArea::query()->firstOrFail()->id,
        ]), 'service_type');
        $this->assertSame(RentalRequestServiceType::Car, $carRequest->fresh()->service_type);
    }

    public function test_stale_edit_cannot_change_service_type_after_concurrent_update(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $service = app(RequestService::class);
        $request = $this->createCarRequest($manager, $customer);

        $simulatedConcurrentUpdate = false;
        RentalRequest::retrieved(function (RentalRequest $retrieved) use ($request, &$simulatedConcurrentUpdate): void {
            if ((int) $retrieved->getKey() !== (int) $request->id || $simulatedConcurrentUpdate) {
                return;
            }

            $simulatedConcurrentUpdate = true;
            DB::table('rental_requests')->where('id', $request->id)->update([
                'service_type' => RentalRequestServiceType::Property->value,
                'car_stage' => null,
                'area_id' => RentalArea::query()->firstOrFail()->id,
            ]);
        });

        $this->assertValidationError(fn () => $service->updateDetails($manager, Department::Rental, $request->id, [
            'notes' => 'تعديل بدأ قبل تغيير نوع الخدمة',
        ]), 'service_type');

        $this->assertTrue($simulatedConcurrentUpdate);
        $this->assertSame(RentalRequestServiceType::Property, $request->fresh()->service_type);
        $this->assertNull($request->fresh()->car_stage);
    }

    public function test_closed_request_cannot_change_its_service_type(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $service = app(RequestService::class);
        $request = $service->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        $service->close($manager, Department::Rental, $request->id, ['outcome' => 'successful']);

        $this->assertValidationError(fn () => $service->updateDetails($manager, Department::Rental, $request->id, [
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithDriver->value,
        ]), 'service_type');

        $this->assertSame(RentalRequestServiceType::Property, $request->fresh()->service_type);
    }

    public function test_car_only_request_closes_only_with_matching_final_car_stage(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $service = app(RequestService::class);
        $request = $this->createCarRequest($manager, $customer);

        $this->assertValidationError(fn () => $service->close($manager, Department::Rental, $request->id, [
            'outcome' => 'successful',
        ]), 'outcome');

        $service->changeCarStage($manager, $request->id, 'car_rented');
        $closed = $service->close($manager, Department::Rental, $request->id, ['outcome' => 'successful']);

        $this->assertSame('car_rented', $closed->car_stage->value);
        $this->assertSame('successful', $closed->outcome->value);
    }

    public function test_unfulfilled_car_request_requires_reason_and_closes_unsuccessfully(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $service = app(RequestService::class);
        $request = $this->createCarRequest($manager, $customer);
        $service->changeCarStage($manager, $request->id, 'car_unfulfilled');

        $this->assertValidationError(fn () => $service->close($manager, Department::Rental, $request->id, [
            'outcome' => 'successful',
        ]), 'outcome');
        $this->assertValidationError(fn () => $service->close($manager, Department::Rental, $request->id, [
            'outcome' => 'unsuccessful',
        ]), 'outcome_reason_id');

        $reason = RentalRequestCloseReason::query()->where('is_active', true)->where('key', '!=', 'car_unavailable')->firstOrFail();
        $closed = $service->close($manager, Department::Rental, $request->id, [
            'outcome' => 'unsuccessful',
            'outcome_reason_id' => $reason->id,
        ]);

        $this->assertSame('car_unfulfilled', $closed->car_stage->value);
        $this->assertSame('unsuccessful', $closed->outcome->value);
    }

    public function test_car_unavailable_reason_can_close_an_unfulfilled_car_request(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $service = app(RequestService::class);
        $request = $this->createCarRequest($manager, $customer);
        $service->changeCarStage($manager, $request->id, 'car_unfulfilled');
        $reason = RentalRequestCloseReason::query()->where('key', 'car_unavailable')->firstOrFail();

        $closed = $service->close($manager, Department::Rental, $request->id, [
            'outcome' => 'unsuccessful',
            'outcome_reason_id' => $reason->id,
        ]);

        $this->assertSame('car_unavailable', $closed->closeReason->key);
        $this->assertSame('unsuccessful', $closed->outcome->value);
    }

    public function test_car_unavailable_reason_cannot_close_a_property_request(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $request = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        $reason = RentalRequestCloseReason::query()->where('key', 'car_unavailable')->firstOrFail();

        $this->assertValidationError(fn () => app(RequestService::class)->close($manager, Department::Rental, $request->id, [
            'outcome' => 'unsuccessful',
            'outcome_reason_id' => $reason->id,
        ]), 'outcome_reason_id');
    }

    public function test_closing_one_service_request_does_not_change_the_other_request_for_customer(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $service = app(RequestService::class);
        $propertyRequest = $service->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        $carRequest = $this->createCarRequest($manager, $customer);

        $service->changeCarStage($manager, $carRequest->id, 'car_rented');
        $service->close($manager, Department::Rental, $carRequest->id, ['outcome' => 'successful']);

        $this->assertSame('active', $propertyRequest->fresh()->status->value);
        $this->assertNull($propertyRequest->fresh()->closed_at);
        $this->assertSame('closed', $carRequest->fresh()->status->value);
        $this->assertSame('successful', $carRequest->fresh()->outcome->value);
    }

    public function test_car_stage_change_is_audited_without_property_stage_history(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $request = $this->createCarRequest($manager, $customer);

        app(RequestService::class)->changeCarStage($manager, $request->id, 'car_follow_up', 'جارٍ متابعة توفر السيارة');

        $this->assertSame('car_follow_up', $request->fresh()->car_stage->value);
        $this->assertDatabaseHas('rental_request_stage_histories', [
            'request_id' => $request->id,
            'from_stage' => 'car_intake',
            'to_stage' => 'car_follow_up',
            'notes' => 'جارٍ متابعة توفر السيارة',
        ]);
        $this->assertDatabaseMissing('rental_request_stage_histories', [
            'request_id' => $request->id,
            'to_stage' => 'unit_search',
        ]);
        $this->assertDatabaseHas('audit_events', [
            'event_key' => 'request.car_stage_changed',
            'subject_id' => $request->id,
        ]);
    }

    public function test_car_request_creation_audit_omits_property_stage(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = $this->createCustomer($manager);
        $request = $this->createCarRequest($manager, $customer);
        $auditEvent = AuditEvent::query()
            ->where('event_key', 'request.created')
            ->where('subject_id', $request->id)
            ->sole();

        $this->assertArrayNotHasKey('stage', $auditEvent->after_values);
        $this->assertSame('car_intake', $auditEvent->after_values['car_stage']);
        $this->assertSame(RentalRequestServiceType::Car->value, $auditEvent->after_values['service_type']);
        $this->assertSame('unit_search', $request->stage->value);
    }

    private function createCustomer(User $manager): RentalCustomer
    {
        return app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل مسار السيارة',
            'phone' => '01012345678',
            'phone_country' => 'EG',
        ]);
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

    private function assertValidationError(callable $operation, string $field): void
    {
        try {
            $operation();
            $this->fail("Expected a validation error for {$field}.");
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey($field, $exception->errors());
        }
    }
}
