<?php

namespace Tests\Feature;

use App\Enums\CarRentalBudgetBasis;
use App\Enums\CarRentalDriverOption;
use App\Enums\CarRentalRequestStage;
use App\Enums\Department;
use App\Enums\RentalRequestServiceType;
use App\Models\RentalArea;
use App\Models\RentalRequest;
use App\Models\User;
use App\Services\CustomerService;
use App\Services\RequestService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarRentalRequestPersistenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_defaults_legacy_rental_request_to_property_without_service_layer(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل إيجار عقاري',
            'phone' => '01012345678',
            'phone_country' => 'EG',
        ]);
        $area = RentalArea::query()->firstOrFail();

        $request = RentalRequest::query()->create([
            'customer_id' => $customer->id,
            'area_id' => $area->id,
            'owner_user_id' => $manager->id,
            'contact_party' => 'customer',
            'budget_declared' => 25000,
            'other_requirements' => 'شقة قريبة من المواصلات',
        ]);
        $request->refresh();

        $this->assertSame(RentalRequestServiceType::Property, $request->service_type);
        $this->assertDatabaseHas('rental_requests', [
            'id' => $request->id,
            'service_type' => 'property',
            'area_id' => $area->id,
            'budget_declared' => 25000,
            'other_requirements' => 'شقة قريبة من المواصلات',
            'car_stage' => null,
        ]);
    }

    public function test_rental_service_type_has_only_property_and_car_options(): void
    {
        $this->assertSame(
            ['property', 'car'],
            array_map(static fn (RentalRequestServiceType $type): string => $type->value, RentalRequestServiceType::cases()),
        );
    }

    public function test_car_only_request_can_store_without_area_and_keep_car_fields(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل تأجير سيارة',
            'phone' => '01012345679',
            'phone_country' => 'EG',
        ]);

        $request = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithoutDriver->value,
            'car_pickup_date' => '2026-12-25',
            'car_return_date' => '2026-12-27',
            'car_type_preference' => 'عائلية',
            'car_budget_declared' => 3000,
            'car_budget_targeted' => 2500,
            'car_budget_currency' => 'USD',
            'car_budget_basis' => CarRentalBudgetBasis::Daily->value,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        $this->assertSame(RentalRequestServiceType::Car, $request->service_type);
        $this->assertSame(CarRentalRequestStage::Intake, $request->car_stage);
        $this->assertSame(CarRentalDriverOption::WithoutDriver, $request->car_driver_option);
        $this->assertSame(CarRentalBudgetBasis::Daily, $request->car_budget_basis);
        $this->assertSame('2026-12-25', $request->car_pickup_date->toDateString());
        $this->assertSame('2026-12-27', $request->car_return_date->toDateString());
        $this->assertNull($request->area_id);
        $this->assertDatabaseHas('rental_requests', [
            'id' => $request->id,
            'service_type' => 'car',
            'area_id' => null,
            'car_stage' => 'car_intake',
            'car_driver_option' => 'without_driver',
            'car_type_preference' => 'عائلية',
            'car_budget_declared' => '3000.00',
            'car_budget_targeted' => '2500.00',
            'car_budget_currency' => 'USD',
            'car_budget_basis' => 'daily',
        ]);

        $this->assertInstanceOf(RentalRequest::class, $request);
    }
}
