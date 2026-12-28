<?php

namespace Tests\Feature;

use App\Enums\CarRentalBudgetBasis;
use App\Enums\CarRentalDriverOption;
use App\Enums\CarRentalRequestStage;
use App\Enums\Department;
use App\Enums\RentalRequestServiceType;
use App\Filament\Resources\RentalRequests\Pages\CreateRentalRequest;
use App\Filament\Resources\RentalRequests\Pages\EditRentalRequest;
use App\Filament\Resources\RentalRequests\Pages\ListRentalRequests;
use App\Filament\Resources\RentalRequests\Pages\ViewRentalRequest;
use App\Filament\Resources\RentalRequests\RentalRequestResource;
use App\Filament\Resources\ResaleRequests\Pages\CreateResaleRequest;
use App\Filament\Widgets\OperationalRequestsOverview;
use App\Models\RentalArea;
use App\Models\RentalCustomer;
use App\Models\RentalRequest;
use App\Models\User;
use App\Services\CustomerService;
use App\Services\RequestService;
use App\Support\RecordCode;
use Filament\Actions\Testing\TestAction;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CarRentalRequestUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_car_fields_are_conditional_on_rental_service_type(): void
    {
        $manager = $this->manager();
        $form = Livewire::actingAs($manager)->test(CreateRentalRequest::class);

        $form
            ->assertFormFieldExists('service_type', fn ($field): bool => $field->getOptions() === RentalRequestServiceType::options())
            ->assertFormFieldIsHidden('car_driver_option')
            ->assertFormFieldIsHidden('car_pickup_date')
            ->assertFormFieldIsVisible('area_id');

        $form
            ->fillForm(['service_type' => RentalRequestServiceType::Car->value])
            ->assertFormFieldIsVisible('car_driver_option')
            ->assertFormFieldIsVisible('car_pickup_date')
            ->assertFormFieldIsVisible('car_return_date')
            ->assertFormFieldIsVisible('car_type_preference')
            ->assertFormFieldIsVisible('car_budget_declared')
            ->assertFormFieldIsVisible('car_budget_targeted')
            ->assertFormFieldIsVisible('car_budget_currency')
            ->assertFormFieldIsVisible('car_budget_basis')
            ->assertFormFieldIsHidden('area_id')
            ->assertFormFieldIsHidden('unit_type');

        $form
            ->fillForm(['service_type' => RentalRequestServiceType::Property->value])
            ->assertFormFieldIsHidden('car_driver_option')
            ->assertFormFieldIsVisible('area_id');

        Livewire::actingAs($manager)
            ->test(CreateResaleRequest::class)
            ->assertFormFieldDoesNotExist('service_type')
            ->assertFormFieldDoesNotExist('car_driver_option')
            ->assertFormFieldDoesNotExist('car_budget_basis');
    }

    public function test_car_only_form_does_not_require_real_estate_area(): void
    {
        $manager = $this->manager();
        $customer = $this->createCustomer($manager);
        $form = Livewire::actingAs($manager)->test(CreateRentalRequest::class);

        $form
            ->fillForm([
                'customer_id' => $customer->id,
                'service_type' => RentalRequestServiceType::Car->value,
                'car_driver_option' => CarRentalDriverOption::WithoutDriver->value,
                'next_follow_up_at' => now()->addDay()->toDateTimeString(),
            ])
            ->assertFormFieldIsHidden('area_id')
            ->call('create')
            ->assertHasNoFormErrors();

        $request = RentalRequest::query()->sole();
        $this->assertSame(RentalRequestServiceType::Car, $request->service_type);
        $this->assertNull($request->area_id);
    }

    public function test_service_type_is_locked_after_request_creation(): void
    {
        $manager = $this->manager();
        $customer = $this->createCustomer($manager);
        $request = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithDriver->value,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        Livewire::actingAs($manager)
            ->test(EditRentalRequest::class, ['record' => $request->id])
            ->assertFormFieldIsDisabled('service_type')
            ->assertFormFieldIsVisible('car_driver_option')
            ->assertFormFieldIsHidden('area_id')
            ->assertFormFieldExists('service_type', fn ($field): bool => $field->getOptions() === [
                RentalRequestServiceType::Car->value => RentalRequestServiceType::Car->label(),
            ]);
    }

    public function test_customer_request_history_shows_property_and_car_as_separate_rows(): void
    {
        $manager = $this->manager();
        $customer = $this->createCustomer($manager);
        $requests = app(RequestService::class);
        $requests->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        $requests->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithoutDriver->value,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        $html = view('filament.modals.customer-requests', [
            'requests' => $customer->requests()->with(['area', 'owner'])->latest()->get(),
            'requestResource' => RentalRequestResource::class,
        ])->render();

        $this->assertSame(1, RentalCustomer::query()->count());
        $this->assertSame(2, $customer->requests()->count());
        $this->assertStringContainsString('إيجار عقاري', $html);
        $this->assertStringContainsString('تأجير سيارة', $html);
        $this->assertSame(1, substr_count($html, 'استقبال'));
    }

    public function test_close_modal_identifies_the_specific_request_and_service(): void
    {
        $manager = $this->manager();
        $customer = $this->createCustomer($manager);
        $propertyRequest = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        $carRequest = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithDriver->value,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        Livewire::actingAs($manager)
            ->test(ListRentalRequests::class)
            ->mountAction(TestAction::make('close')->table($carRequest))
            ->assertSee(RecordCode::request(Department::Rental, $carRequest->id))
            ->assertSee('تأجير سيارة');

        Livewire::actingAs($manager)
            ->test(ListRentalRequests::class)
            ->mountAction(TestAction::make('close')->table($propertyRequest))
            ->assertSee(RecordCode::request(Department::Rental, $propertyRequest->id))
            ->assertSee('إيجار عقاري');
    }

    public function test_dashboard_separates_rental_request_total_from_unique_customer_total(): void
    {
        $manager = $this->manager();
        $customer = $this->createCustomer($manager);
        app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithoutDriver->value,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        Livewire::actingAs($manager)
            ->test(OperationalRequestsOverview::class)
            ->assertSeeInOrder(['الإيجار • إجمالي الطلبات', '2', 'الإيجار • عملاء فريدون', '1']);
    }

    public function test_car_budget_basis_is_required_only_when_a_car_budget_is_entered(): void
    {
        $manager = $this->manager();
        $customer = $this->createCustomer($manager);
        $this->assertSame(['daily', 'monthly', 'total'], array_keys(CarRentalBudgetBasis::options()));

        Livewire::actingAs($manager)
            ->test(CreateRentalRequest::class)
            ->fillForm([
                'customer_id' => $customer->id,
                'service_type' => RentalRequestServiceType::Car->value,
                'car_driver_option' => CarRentalDriverOption::WithDriver->value,
                'next_follow_up_at' => now()->addDay()->toDateTimeString(),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $budgetForm = Livewire::actingAs($manager)->test(CreateRentalRequest::class);
        $budgetForm
            ->fillForm([
                'customer_id' => $customer->id,
                'service_type' => RentalRequestServiceType::Car->value,
                'car_driver_option' => CarRentalDriverOption::WithDriver->value,
                'car_budget_declared' => 3000,
                'next_follow_up_at' => now()->addDay()->toDateTimeString(),
            ])
            ->assertFormFieldExists('car_budget_basis', fn ($field): bool => $field->getOptions() === CarRentalBudgetBasis::options()
                && $field->isRequired())
            ->call('create')
            ->assertHasFormErrors(['car_budget_basis']);

        $budgetForm
            ->fillForm(['car_budget_basis' => CarRentalBudgetBasis::Monthly->value])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('rental_requests', [
            'car_budget_declared' => 3000,
            'car_budget_basis' => 'monthly',
        ]);
    }

    public function test_car_stage_and_service_type_appear_in_rental_request_details_and_list(): void
    {
        $manager = $this->manager();
        $customer = $this->createCustomer($manager);
        $request = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithoutDriver->value,
            'car_pickup_date' => '2026-12-25',
            'car_return_date' => '2026-12-27',
            'car_type_preference' => 'عائلية',
            'car_budget_declared' => 3000,
            'car_budget_basis' => CarRentalBudgetBasis::Daily->value,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        Livewire::actingAs($manager)
            ->test(ViewRentalRequest::class, ['record' => $request->id])
            ->assertOk()
            ->assertSee('تأجير السيارة')
            ->assertSee('تأجير سيارة')
            ->assertSee('بدون سائق')
            ->assertSee('تاريخ الاستلام')
            ->assertSee('تاريخ الإعادة')
            ->assertSee('عائلية')
            ->assertSee('ميزانية السيارة التي ذكرها العميل')
            ->assertSee('يومي')
            ->assertSee('المرحلة');
        $this->assertSame('EGP', $request->car_budget_currency);

        $list = Livewire::actingAs($manager)
            ->test(ListRentalRequests::class)
            ->assertCanSeeTableRecords([$request])
            ->assertSee('تأجير سيارة')
            ->assertSee('مرحلة السيارة')
            ->assertSee('استقبال')
            ->assertActionVisible(TestAction::make('changeCarStage')->table($request));

        $list
            ->mountAction(TestAction::make('changeCarStage')->table($request))
            ->assertFormFieldExists('car_stage', fn ($field): bool => $field->getOptions() === CarRentalRequestStage::options());
    }

    public function test_car_stage_action_is_hidden_for_property_only_requests(): void
    {
        $manager = $this->manager();
        $customer = $this->createCustomer($manager);
        $request = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        $carRequest = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithoutDriver->value,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        $closedCarRequest = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithDriver->value,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        app(RequestService::class)->changeCarStage($manager, $closedCarRequest->id, 'car_rented');
        app(RequestService::class)->close($manager, Department::Rental, $closedCarRequest->id, ['outcome' => 'successful']);

        Livewire::actingAs($manager)
            ->test(ListRentalRequests::class)
            ->assertActionHidden(TestAction::make('changeCarStage')->table($request))
            ->assertActionVisible(TestAction::make('changeCarStage')->table($carRequest))
            ->assertActionHidden(TestAction::make('changeStage')->table($carRequest))
            ->assertActionHidden(TestAction::make('createRecommendation')->table($carRequest))
            ->assertActionVisible(TestAction::make('close')->table($carRequest))
            ->assertActionHidden(TestAction::make('createDeal')->table($closedCarRequest))
            ->assertActionHidden(TestAction::make('viewDeal')->table($closedCarRequest));
    }

    public function test_employee_cannot_access_car_request_through_resale_resource_or_actions(): void
    {
        $manager = $this->manager();
        $customer = $this->createCustomer($manager);
        $request = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'service_type' => RentalRequestServiceType::Car->value,
            'car_driver_option' => CarRentalDriverOption::WithDriver->value,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        $resaleEmployee = User::factory()->create(['is_company_manager' => false]);
        $resaleEmployee->departmentMemberships()->create(['department' => Department::Resale]);

        $this->actingAs($resaleEmployee)
            ->get('/admin/resale-requests/create')
            ->assertOk();
        $this->actingAs($resaleEmployee)
            ->get('/admin/resale-requests/'.$request->id)
            ->assertStatus(404);
        Livewire::actingAs($resaleEmployee)
            ->test(CreateResaleRequest::class)
            ->assertFormFieldDoesNotExist('service_type')
            ->assertFormFieldDoesNotExist('car_driver_option')
            ->assertFormFieldDoesNotExist('car_stage');

        try {
            app(RequestService::class)->changeCarStage($resaleEmployee, $request->id, 'car_follow_up');
            $this->fail('A resale-only employee must not access a rental car-stage action.');
        } catch (AuthorizationException) {
            $this->assertSame('car_intake', $request->fresh()->car_stage->value);
        }
    }

    private function manager(): User
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        return $manager;
    }

    private function createCustomer(User $manager): RentalCustomer
    {
        return app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل واجهة السيارة',
            'phone' => '01012345678',
            'phone_country' => 'EG',
        ]);
    }
}
