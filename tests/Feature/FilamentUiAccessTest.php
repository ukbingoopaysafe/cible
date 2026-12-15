<?php

namespace Tests\Feature;

use App\Enums\Department;
use App\Enums\FinishingLevel;
use App\Enums\RequestStatus;
use App\Enums\RequestUnitType;
use App\Filament\Resources\RentalAreas\Pages\ListRentalAreas;
use App\Filament\Resources\RentalAuditEvents\Pages\ListRentalAuditEvents;
use App\Filament\Resources\RentalBrokers\Pages\ListRentalBrokers;
use App\Filament\Resources\RentalCloseReasons\Pages\ListRentalCloseReasons;
use App\Filament\Resources\RentalCustomerFollowUps\Pages\ListRentalCustomerFollowUps;
use App\Filament\Resources\RentalCustomers\Pages\ListRentalCustomers;
use App\Filament\Resources\RentalLeadSources\Pages\ListRentalLeadSources;
use App\Filament\Resources\RentalRequests\Pages\CreateRentalRequest;
use App\Filament\Resources\RentalRequests\Pages\EditRentalRequest;
use App\Filament\Resources\RentalRequests\Pages\ListRentalRequests;
use App\Filament\Resources\RentalRequests\Pages\ViewRentalRequest;
use App\Filament\Resources\ResaleAreas\Pages\ListResaleAreas;
use App\Filament\Resources\ResaleCloseReasons\Pages\ListResaleCloseReasons;
use App\Filament\Resources\ResaleRequests\Pages\CreateResaleRequest;
use App\Filament\Resources\ResaleRequests\Pages\ListResaleRequests;
use App\Filament\Resources\ResaleRequests\Pages\ViewResaleRequest;
use App\Filament\Resources\Staff\Pages\ListStaff;
use App\Filament\Widgets\OperationalRequestsOverview;
use App\Models\RentalArea;
use App\Models\RentalBroker;
use App\Models\RentalCustomer;
use App\Models\RentalCustomerFollowUp;
use App\Models\RentalFieldInspection;
use App\Models\RentalRecommendation;
use App\Models\RentalRequestCloseReason;
use App\Models\RentalRequest;
use App\Models\RentalViewing;
use App\Models\ResaleArea;
use App\Models\ResaleBroker;
use App\Models\ResaleFieldInspection;
use App\Models\ResaleRecommendation;
use App\Models\ResaleRequest;
use App\Models\ResaleRequestCloseReason;
use App\Models\User;
use App\Services\BrokerService;
use App\Services\CustomerService;
use App\Services\DealService;
use App\Services\RequestService;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentUiAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_manager_can_render_every_primary_operational_page(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $rentalRequest = $this->createRentalRequest($manager);
        $resaleRequest = $this->createResaleRequest($manager);

        $paths = [
            '/admin',
            '/admin/staff',
            '/admin/rental-customers',
            '/admin/rental-brokers',
            '/admin/rental-lead-sources',
            '/admin/rental-close-reasons',
            '/admin/rental-audit-events',
            '/admin/rental-requests',
            '/admin/rental-requests/create',
            "/admin/rental-requests/{$rentalRequest->id}",
            "/admin/rental-requests/{$rentalRequest->id}/edit",
            '/admin/rental-customer-follow-ups',
            '/admin/resale-customers',
            '/admin/resale-brokers',
            '/admin/resale-areas',
            '/admin/resale-lead-sources',
            '/admin/resale-close-reasons',
            '/admin/resale-audit-events',
            '/admin/resale-requests',
            '/admin/resale-requests/create',
            "/admin/resale-requests/{$resaleRequest->id}",
            "/admin/resale-requests/{$resaleRequest->id}/edit",
            '/admin/resale-customer-follow-ups',
        ];

        foreach ($paths as $path) {
            $this->actingAs($manager)->get($path)->assertOk();
        }
    }

    public function test_rental_employee_can_render_rental_pages_and_cannot_open_resale_or_staff_pages(): void
    {
        $employee = User::factory()->create(['is_company_manager' => false]);
        $employee->departmentMemberships()->create(['department' => Department::Rental]);
        $request = $this->createRentalRequest($employee);
        $manager = User::factory()->create(['is_company_manager' => true]);
        $resaleRequest = $this->createResaleRequest($manager);

        foreach ([
            '/admin',
            '/admin/rental-customers',
            '/admin/rental-brokers',
            '/admin/rental-audit-events',
            '/admin/rental-requests',
            '/admin/rental-requests/create',
            "/admin/rental-requests/{$request->id}",
            "/admin/rental-requests/{$request->id}/edit",
            '/admin/rental-customer-follow-ups',
        ] as $path) {
            $this->actingAs($employee)->get($path)->assertOk();
        }

        foreach ([
            '/admin/staff',
            '/admin/rental-areas',
            '/admin/rental-lead-sources',
            '/admin/rental-close-reasons',
            '/admin/resale-customers',
            '/admin/resale-brokers',
            '/admin/resale-areas',
            '/admin/resale-lead-sources',
            '/admin/resale-close-reasons',
            '/admin/resale-audit-events',
            '/admin/resale-requests',
            '/admin/resale-requests/create',
            '/admin/resale-customer-follow-ups',
        ] as $path) {
            $this->actingAs($employee)->get($path)->assertForbidden();
        }

        foreach ([
            "/admin/resale-requests/{$resaleRequest->id}",
            "/admin/resale-requests/{$resaleRequest->id}/edit",
        ] as $path) {
            $this->assertContains($this->actingAs($employee)->get($path)->status(), [403, 404]);
        }
    }

    public function test_manager_can_create_and_edit_a_rental_request_through_the_filament_forms(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل نموذج الواجهة',
            'phone' => '01012345553',
            'phone_country' => 'EG',
        ]);
        $area = RentalArea::query()->firstOrFail();

        Livewire::actingAs($manager)
            ->test(CreateRentalRequest::class)
            ->fillForm([
                'customer_id' => $customer->id,
                'area_id' => $area->id,
                'owner_user_id' => $manager->id,
                'next_follow_up_at' => now()->addDay()->toDateTimeString(),
                'unit_type' => RequestUnitType::Other->value,
                'unit_type_other' => 'دوبلكس',
                'finishing' => FinishingLevel::Other->value,
                'finishing_other' => 'تشطيب خاص',
                'budget_declared' => 22000,
                'budget_currency' => 'EGP',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $request = RentalRequest::query()->sole();

        Livewire::actingAs($manager)
            ->test(EditRentalRequest::class, ['record' => $request->id])
            ->fillForm([
                'other_requirements' => 'مصعد وموقف سيارة',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('rental_requests', [
            'id' => $request->id,
            'unit_type_other' => 'دوبلكس',
            'finishing_other' => 'تشطيب خاص',
            'other_requirements' => 'مصعد وموقف سيارة',
        ]);
    }

    public function test_manager_can_create_a_resale_request_through_the_filament_form(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $customer = app(CustomerService::class)->create($manager, Department::Resale, [
            'name' => 'مشتري نموذج الواجهة',
            'phone' => '01012345554',
            'phone_country' => 'EG',
        ]);

        Livewire::actingAs($manager)
            ->test(CreateResaleRequest::class)
            ->fillForm([
                'customer_id' => $customer->id,
                'area_id' => ResaleArea::query()->firstOrFail()->id,
                'owner_user_id' => $manager->id,
                'next_follow_up_at' => now()->addDay()->toDateTimeString(),
                'unit_type' => RequestUnitType::Other->value,
                'unit_type_other' => 'شقة بحديقة',
                'budget_declared' => 3500000,
                'budget_targeted' => 3200000,
                'budget_currency' => 'EGP',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('resale_requests', [
            'customer_id' => $customer->id,
            'unit_type' => RequestUnitType::Other->value,
            'unit_type_other' => 'شقة بحديقة',
            'budget_declared' => 3500000,
            'budget_targeted' => 3200000,
            'budget_currency' => 'EGP',
        ]);
    }

    public function test_manager_can_run_the_rental_request_lifecycle_through_table_actions(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $request = $this->createRentalRequest($manager);
        $page = Livewire::actingAs($manager)->test(ListRentalRequests::class)
            ->assertActionExists('create');

        $page->callAction(TestAction::make('changeStage')->table($request), [
            'stage' => 'recommendation',
            'notes' => 'تمت مراجعة الاحتياج',
        ])->assertHasNoTableActionErrors();

        $request->refresh();
        $this->assertSame('recommendation', $request->stage->value);

        $page->callAction(TestAction::make('recordContact')->table($request), [
            'channel' => 'phone',
            'occurred_at' => now()->subMinute()->toDateTimeString(),
            'result' => 'تم التواصل مع العميل',
            'next_action' => 'إرسال الترشيحات',
        ])->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('rental_activities', [
            'rental_request_id' => $request->id,
            'channel' => 'phone',
            'result' => 'تم التواصل مع العميل',
        ]);

        $page->callAction(TestAction::make('pause')->table($request), [
                'pause_reason' => 'انتظار رد العميل',
                'resume_at' => now()->addDays(7)->toDateTimeString(),
                'resume_follow_up_at' => now()->addDays(8)->toDateTimeString(),
            ])
            ->assertHasNoTableActionErrors();

        $request->refresh();
        $this->assertSame('paused', $request->status->value);

        $page->callAction(TestAction::make('resume')->table($request), [
            'next_follow_up_at' => now()->addDays(2)->toDateTimeString(),
            'notes' => 'عاد العميل للمتابعة',
        ])->assertHasNoTableActionErrors();

        $request->refresh();
        $this->assertSame('active', $request->status->value);

        $page->callAction(TestAction::make('close')->table($request), [
            'outcome' => 'unsuccessful',
            'outcome_reason_id' => RentalRequestCloseReason::query()->where('is_active', true)->firstOrFail()->id,
        ])->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('rental_requests', [
            'id' => $request->id,
            'status' => 'closed',
            'outcome' => 'unsuccessful',
        ]);
    }

    public function test_manager_can_create_a_rental_deal_and_customer_follow_up_through_the_request_action(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $request = $this->createRentalRequest($manager);
        $page = Livewire::actingAs($manager)->test(ListRentalRequests::class);

        $page->callAction(TestAction::make('close')->table($request), [
            'outcome' => 'successful',
        ])->assertHasNoTableActionErrors();

        $request->refresh();
        $page->callAction(TestAction::make('createDeal')->table($request), [
            'deal_date' => now()->toDateString(),
            'agreed_total_value' => 180000,
            'currency' => 'EGP',
            'rental_term' => 'yearly',
            'rental_term_count' => 1,
            'payment_schedule' => 'monthly',
            'commissions' => [[
                'payer' => 'الشركة',
                'recipient' => 'الوسيط',
                'calculation_type' => 'percentage',
                'agreed_value' => 120,
            ]],
        ])->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('rental_deals', [
            'request_id' => $request->id,
            'agreed_total_value' => 180000,
            'rental_term' => 'yearly',
            'payment_schedule' => 'monthly',
        ]);
        $this->assertDatabaseHas('rental_deal_commissions', [
            'calculation_type' => 'percentage',
            'agreed_value' => 120,
        ]);
        $this->assertDatabaseHas('rental_aftercare', [
            'customer_id' => $request->customer_id,
            'owner_user_id' => $manager->id,
        ]);
    }

    public function test_manager_can_record_a_customer_follow_up_activity_through_the_customer_action(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل المتابعة',
            'phone' => '01012345556',
            'phone_country' => 'EG',
        ]);
        $request = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        app(RequestService::class)->close($manager, Department::Rental, $request->id, ['outcome' => 'successful']);
        app(DealService::class)->createFromRequest($manager, Department::Rental, $request->id, [
            'deal_date' => now()->toDateString(),
            'agreed_total_value' => 180000,
            'currency' => 'EGP',
            'rental_term' => 'monthly',
            'rental_term_count' => 1,
            'payment_schedule' => 'monthly',
        ]);

        Livewire::actingAs($manager)
            ->test(ListRentalCustomers::class)
            ->callAction(TestAction::make('recordCustomerFollowUpActivity')->table($customer), [
                'follow_up_id' => RentalCustomerFollowUp::query()->where('customer_id', $customer->id)->firstOrFail()->id,
                'channel' => 'whatsapp',
                'occurred_at' => now()->subMinute()->toDateTimeString(),
                'result' => 'تم الاطمئنان على العميل',
                'next_follow_up_at' => now()->addMonth()->toDateTimeString(),
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('rental_aftercare_activities', [
            'aftercare_id' => RentalCustomerFollowUp::query()->where('customer_id', $customer->id)->firstOrFail()->id,
            'channel' => 'whatsapp',
            'result' => 'تم الاطمئنان على العميل',
        ]);
    }

    public function test_manager_can_complete_the_recommendation_and_viewing_workflow_through_request_actions(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $request = $this->createRentalRequest($manager);
        $page = Livewire::actingAs($manager)->test(ListRentalRequests::class);

        $page->callAction(TestAction::make('createRecommendation')->table($request), [
            'listing_code' => '10101',
            'unit_type' => 'شقة',
            'unit_area' => 120,
            'location_description' => 'التجمع الخامس',
            'asking_price' => 25000,
            'currency' => 'EGP',
        ])->assertHasNoTableActionErrors();

        $recommendation = RentalRecommendation::query()->sole();
        $page->callAction(TestAction::make('changeRecommendationStatus')->table($request), [
            'recommendation_id' => $recommendation->id,
            'status' => 'shared',
        ])->assertHasNoTableActionErrors();

        $page->callAction(TestAction::make('recordFieldInspection')->table($request), [
            'recommendation_id' => $recommendation->id,
            'field_representative_name' => 'مندوب الفحص',
            'inspected_at' => now()->subMinute()->toDateTimeString(),
            'photo_match' => 'matches',
            'contact_role' => 'owner',
            'contact_name' => 'اسم مالك سري',
            'phone' => '01012345678',
            'phone_country' => 'EG',
            'link_request_broker' => false,
            'notes' => 'ملاحظات الفحص',
        ])->assertHasNoTableActionErrors();

        $page->callAction(TestAction::make('scheduleViewing')->table($request), [
            'recommendation_id' => $recommendation->id,
            'scheduled_at' => now()->addDays(2)->toDateTimeString(),
            'field_representative_name' => 'مندوب المعاينة',
        ])->assertHasNoTableActionErrors();

        $viewing = RentalViewing::query()->sole();
        $page->callAction(TestAction::make('recordViewingResult')->table($request), [
            'viewing_id' => $viewing->id,
            'result' => 'awaiting_customer_reply',
            'customer_feedback' => 'الوحدة مناسبة للعميل',
        ])->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('rental_recommendations', [
            'id' => $recommendation->id,
            'status' => 'shared',
        ]);
        $inspection = RentalFieldInspection::query()->sole();
        $this->assertSame('owner', $inspection->contact_role);
        $this->assertSame('اسم مالك سري', $inspection->contact_name);
        $this->assertSame('+201012345678', $inspection->contact_phone_e164);
        $this->assertDatabaseHas('rental_viewings', [
            'id' => $viewing->id,
            'result' => 'awaiting_customer_reply',
        ]);

        Livewire::actingAs($manager)
            ->test(ListRentalAuditEvents::class)
            ->assertSee('تسجيل فحص الشقة')
            ->assertDontSee('تسجيل فحص ميداني')
            ->assertSee('فحص الشقة #'.$inspection->id)
            ->assertDontSee('اسم مالك سري')
            ->assertDontSee('+201012345678');
    }

    public function test_manager_can_record_resale_inspection_with_contact_and_history_displays_snapshot_and_legacy_defects(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $request = $this->createResaleRequest($manager);
        $broker = ResaleBroker::query()->create(['name' => 'وسيط إعادة البيع']);
        $request->forceFill(['broker_id' => $broker->id])->save();
        $page = Livewire::actingAs($manager)->test(ListResaleRequests::class);

        $page->callAction(TestAction::make('createRecommendation')->table($request), [
            'listing_code' => '20202',
            'unit_type' => 'شقة',
            'unit_area' => 120,
            'location_description' => 'مدينة نصر',
            'asking_price' => 2500000,
            'currency' => 'EGP',
        ])->assertHasNoTableActionErrors();

        $recommendation = ResaleRecommendation::query()->sole();
        $page->callAction(TestAction::make('changeRecommendationStatus')->table($request), [
            'recommendation_id' => $recommendation->id,
            'status' => 'shared',
        ])->assertHasNoTableActionErrors();

        $page->callAction(TestAction::make('recordFieldInspection')->table($request), [
            'recommendation_id' => $recommendation->id,
            'field_representative_name' => 'مندوب إعادة البيع',
            'inspected_at' => now()->subMinute()->toDateTimeString(),
            'photo_match' => 'partly_matches',
            'contact_role' => 'broker',
            'contact_name' => 'وسيط الوحدة',
            'phone' => '01012345678',
            'phone_country' => 'EG',
            'link_request_broker' => true,
            'shown_request_broker_id' => $broker->id,
            'notes' => 'ملاحظات إعادة البيع',
        ])->assertHasNoTableActionErrors();

        $inspection = ResaleFieldInspection::query()->sole();
        $this->assertSame($broker->id, $inspection->linked_broker_id);
        $inspection->forceFill(['observed_defects' => 'عيب تاريخي'])->save();
        $history = $this->view('filament.modals.request-property-history', ['record' => $request->fresh()]);
        $history->assertSee('فحص الشقة')
            ->assertSee('وسيط الوحدة')
            ->assertSee('وسيط إعادة البيع')
            ->assertSee('+201012345678')
            ->assertSee('ملاحظات إعادة البيع')
            ->assertSee('عيوب سابقة')
            ->assertSee('عيب تاريخي');
    }

    public function test_employee_can_request_and_manager_can_approve_reassignment_through_request_actions(): void
    {
        $employee = User::factory()->create(['is_company_manager' => false]);
        $employee->departmentMemberships()->create(['department' => Department::Rental]);
        $target = User::factory()->create(['is_company_manager' => false]);
        $target->departmentMemberships()->create(['department' => Department::Rental]);
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $request = $this->createRentalRequest($employee);

        Livewire::actingAs($employee)
            ->test(ListRentalRequests::class)
            ->callAction(TestAction::make('requestReassignment')->table($request), [
                'target_user_id' => $target->id,
                'reason' => 'العميل يفضل متابعة الموظف الآخر',
            ])
            ->assertHasNoTableActionErrors();

        Livewire::actingAs($manager)
            ->test(ListRentalRequests::class)
            ->callAction(TestAction::make('approveReassignment')->table($request))
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('rental_requests', [
            'id' => $request->id,
            'owner_user_id' => $target->id,
        ]);
        $this->assertDatabaseHas('rental_request_reassignments', [
            'request_id' => $request->id,
            'requested_by' => $employee->id,
            'to_user_id' => $target->id,
            'status' => 'approved',
        ]);
    }

    public function test_manager_can_create_staff_customer_and_broker_through_their_list_actions(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        Livewire::actingAs($manager)
            ->test(ListStaff::class)
            ->callAction(TestAction::make('createEmployee'), [
                'name' => 'موظف واجهة',
                'email' => 'ui-staff@example.test',
                'password' => 'StrongPass123!',
                'departments' => [Department::Rental->value],
                'can_add_rental_areas' => true,
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('users', [
            'name' => 'موظف واجهة',
            'email' => 'ui-staff@example.test',
            'can_add_rental_areas' => true,
        ]);

        Livewire::actingAs($manager)
            ->test(ListRentalCustomers::class)
            ->callAction(TestAction::make('createCustomer'), [
                'name' => 'عميل قائمة الواجهة',
                'phones' => [[
                    'phone' => '01012345557',
                    'phone_country' => 'EG',
                ]],
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('rental_customers', ['name' => 'عميل قائمة الواجهة']);

        Livewire::actingAs($manager)
            ->test(ListRentalBrokers::class)
            ->callAction(TestAction::make('createBroker'), [
                'name' => 'وسيط قائمة الواجهة',
                'phones' => [[
                    'phone' => '01012345558',
                    'phone_country' => 'EG',
                ]],
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('rental_brokers', ['name' => 'وسيط قائمة الواجهة']);
    }

    public function test_manager_can_edit_and_delete_a_broker_through_list_actions(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $broker = app(BrokerService::class)->create($manager, Department::Rental, [
            'name' => 'وسيط تعديل الواجهة',
            'phones' => [[
                'phone' => '01012345560',
                'phone_country' => 'EG',
                'is_primary' => true,
            ]],
        ]);

        Livewire::actingAs($manager)
            ->test(ListRentalBrokers::class)
            ->callAction(TestAction::make('editBroker')->table($broker), [
                'name' => 'وسيط معدل من الواجهة',
                'phones' => [[
                    'phone' => '01012345561',
                    'phone_country' => 'EG',
                ]],
            ])
            ->assertHasNoTableActionErrors();

        $updatedBroker = RentalBroker::query()->findOrFail($broker->id);
        $this->assertSame('وسيط معدل من الواجهة', $updatedBroker->name);
        $this->assertSame('+201012345561', $updatedBroker->primaryPhone()?->phone_e164);

        Livewire::actingAs($manager)
            ->test(ListRentalBrokers::class)
            ->callAction(TestAction::make('deleteBroker')->table($broker), [
                'reason' => 'اختبار حذف وسيط من الواجهة',
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseMissing('rental_brokers', ['id' => $broker->id]);
        $this->assertDatabaseHas('audit_events', [
            'event_key' => 'broker.deleted',
            'subject_id' => $broker->id,
            'actor_user_id' => $manager->id,
            'reason' => 'اختبار حذف وسيط من الواجهة',
        ]);
    }

    public function test_broker_action_shows_only_its_section_requests_as_read_only_history(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $broker = RentalBroker::query()->create(['name' => 'وسيط سجل الطلبات']);
        $request = $this->createRentalRequest($manager);
        $request->forceFill(['broker_id' => $broker->id])->save();

        $this->assertSame(1, $broker->requests()->count());
        Livewire::actingAs($manager)
            ->test(ListRentalBrokers::class)
            ->assertActionVisible(TestAction::make('viewBrokerRequests')->table($broker))
            ->callAction(TestAction::make('viewBrokerRequests')->table($broker))
            ->assertHasNoTableActionErrors();

        $history = $this->view('filament.modals.broker-requests', [
            'requests' => $broker->requests()->with(['customer', 'area', 'owner'])->get(),
            'department' => Department::Rental,
        ]);
        $history->assertSee(\App\Support\RecordCode::request(Department::Rental, $request->id))
            ->assertSee($request->customer->name)
            ->assertSee('بحث عن وحدات');
    }

    public function test_manager_can_manage_rental_reference_lists_through_list_actions(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        Livewire::actingAs($manager)
            ->test(ListRentalAreas::class)
            ->callAction(TestAction::make('createArea'), [
                'governorate' => 'القاهرة',
                'name' => 'منطقة اختبار الواجهة',
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('rental_areas', [
            'governorate' => 'القاهرة',
            'name' => 'منطقة اختبار الواجهة',
        ]);

        Livewire::actingAs($manager)
            ->test(ListRentalLeadSources::class)
            ->callAction(TestAction::make('addLeadSource'), [
                'name' => 'مورد اختبار الواجهة',
                'type' => 'awareness',
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('rental_lead_sources', ['name' => 'مورد اختبار الواجهة', 'type' => 'awareness']);

        Livewire::actingAs($manager)
            ->test(ListRentalCloseReasons::class)
            ->callAction(TestAction::make('addCloseReason'), ['name' => 'تصنيف اختبار الواجهة'])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('rental_request_close_reasons', ['name' => 'تصنيف اختبار الواجهة']);
    }

    public function test_customer_status_column_shows_active_and_archived_states(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $activeCustomer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل نشط',
            'phone' => '01012345570',
            'phone_country' => 'EG',
        ]);
        $archivedCustomer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل مؤرشف',
            'phone' => '01012345571',
            'phone_country' => 'EG',
        ]);
        app(CustomerService::class)->archive($manager, Department::Rental, $archivedCustomer->id);

        Livewire::actingAs($manager)
            ->test(ListRentalCustomers::class)
            ->set('activeTab', 'all')
            ->assertTableColumnFormattedStateSet('deleted_at', 'نشط', $activeCustomer)
            ->assertTableColumnFormattedStateSet(
                'deleted_at',
                'مؤرشف',
                RentalCustomer::withTrashed()->findOrFail($archivedCustomer->id),
            );
    }

    public function test_manager_can_archive_and_restore_a_customer_and_area_through_list_actions(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل الأرشفة من الواجهة',
            'phone' => '01012345559',
            'phone_country' => 'EG',
        ]);
        $area = RentalArea::query()->firstOrFail();

        Livewire::actingAs($manager)
            ->test(ListRentalCustomers::class)
            ->callAction(TestAction::make('archiveCustomer')->table($customer))
            ->assertHasNoTableActionErrors();

        $this->assertSoftDeleted('rental_customers', ['id' => $customer->id]);

        $archivedCustomer = RentalCustomer::withTrashed()->findOrFail($customer->id);
        Livewire::actingAs($manager)
            ->test(ListRentalCustomers::class)
            ->set('activeTab', 'archived')
            ->callAction(TestAction::make('restoreCustomer')->table($archivedCustomer))
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('rental_customers', ['id' => $customer->id, 'deleted_at' => null]);

        Livewire::actingAs($manager)
            ->test(ListRentalAreas::class)
            ->callAction(TestAction::make('archiveArea')->table($area))
            ->assertHasNoTableActionErrors();

        $this->assertSoftDeleted('rental_areas', ['id' => $area->id]);

        $archivedArea = RentalArea::withTrashed()->findOrFail($area->id);
        Livewire::actingAs($manager)
            ->test(ListRentalAreas::class)
            ->filterTable('trashed', false)
            ->callAction(TestAction::make('restoreArea')->table($archivedArea))
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('rental_areas', ['id' => $area->id, 'deleted_at' => null]);
    }

    public function test_manager_can_view_and_restore_archived_customer_from_archived_tab(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $employee = User::factory()->create(['is_company_manager' => false]);
        $employee->departmentMemberships()->create(['department' => Department::Rental]);

        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل تبويب الأرشيف',
            'phone' => '01012345569',
            'phone_country' => 'EG',
        ]);
        app(CustomerService::class)->archive($manager, Department::Rental, $customer->id);

        Livewire::actingAs($employee)
            ->test(ListRentalCustomers::class)
            ->assertDontSee('المؤرشفون')
            ->assertDontSee('عميل تبويب الأرشيف');

        $archivedCustomer = RentalCustomer::withTrashed()->findOrFail($customer->id);
        Livewire::actingAs($manager)
            ->test(ListRentalCustomers::class)
            ->assertSee('المؤرشفون')
            ->set('activeTab', 'archived')
            ->assertSee('عميل تبويب الأرشيف')
            ->callAction(TestAction::make('restoreCustomer')->table($archivedCustomer))
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('rental_customers', ['id' => $customer->id, 'deleted_at' => null]);
    }

    public function test_manager_can_create_a_broker_request_then_link_the_customer_through_the_request_action(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $broker = app(BrokerService::class)->create($manager, Department::Rental, [
            'name' => 'وسيط طلب الواجهة',
            'phone' => '01012345560',
            'phone_country' => 'EG',
        ]);
        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل ربط الواجهة',
            'phone' => '01012345561',
            'phone_country' => 'EG',
        ]);

        Livewire::actingAs($manager)
            ->test(CreateRentalRequest::class)
            ->fillForm([
                'broker_id' => $broker->id,
                'area_id' => RentalArea::query()->firstOrFail()->id,
                'owner_user_id' => $manager->id,
                'next_follow_up_at' => now()->addDay()->toDateTimeString(),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $request = RentalRequest::query()->sole();
        $this->assertNull($request->customer_id);
        $this->assertSame($broker->id, $request->broker_id);

        Livewire::actingAs($manager)
            ->test(ListRentalRequests::class)
            ->callAction(TestAction::make('linkCustomer')->table($request), [
                'customer_id' => $customer->id,
                'make_contact' => true,
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('rental_requests', [
            'id' => $request->id,
            'customer_id' => $customer->id,
            'broker_id' => $broker->id,
            'contact_party' => 'customer',
        ]);
    }

    public function test_manager_can_create_a_resale_deal_with_seller_details_through_the_request_action(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $request = $this->createResaleRequest($manager);
        $page = Livewire::actingAs($manager)->test(ListResaleRequests::class);

        $page->callAction(TestAction::make('close')->table($request), [
            'outcome' => 'successful',
        ])->assertHasNoTableActionErrors();

        $page->callAction(TestAction::make('createDeal')->table($request), [
            'deal_date' => now()->toDateString(),
            'agreed_total_value' => 4500000,
            'currency' => 'EGP',
            'seller_name' => 'مالك الوحدة',
            'seller_phone' => '0512345678',
            'seller_phone_country' => 'SA',
        ])->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('resale_deals', [
            'request_id' => $request->id,
            'agreed_total_value' => 4500000,
            'seller_name' => 'مالك الوحدة',
            'seller_phone' => '+966512345678',
            'seller_phone_country' => 'SA',
        ]);
        $this->assertDatabaseHas('resale_aftercare', [
            'customer_id' => $request->customer_id,
            'owner_user_id' => $manager->id,
        ]);
    }

    public function test_operational_dashboard_limits_employee_metrics_to_assigned_department(): void
    {
        $employee = User::factory()->create(['is_company_manager' => false]);
        $employee->departmentMemberships()->create(['department' => Department::Rental]);
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $this->createRentalRequest($employee);
        $this->createResaleRequest($manager);

        Livewire::actingAs($employee)
            ->test(OperationalRequestsOverview::class)
            ->assertSee('الإيجار • طلبات نشطة')
            ->assertDontSee('البيع • طلبات نشطة');

        $employee->departmentMemberships()->create(['department' => Department::Resale]);

        Livewire::actingAs($employee)
            ->test(OperationalRequestsOverview::class)
            ->assertSee('الإيجار • طلبات نشطة')
            ->assertSee('البيع • طلبات نشطة');

        Livewire::actingAs($manager)
            ->test(OperationalRequestsOverview::class)
            ->assertSee('الإيجار • طلبات نشطة')
            ->assertSee('البيع • طلبات نشطة')
            ->assertSee('filters[status][value]=active', false)
            ->assertSee('filters[follow_up_window][value]=overdue', false)
            ->assertSee('filters[follow_up_window][value]=today', false)
            ->assertSee('filters[customer_link][value]=unlinked', false)
            ->assertSee('filters[status][value]=paused', false)
            ->assertSee('filters[urgency][value]=overdue', false)
            ->assertSee('filters[urgency][value]=today', false);

        // Verify URL query filters actually filter ListRentalRequests and closed outcomes distinguish the stage label.
        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل فلاتر اللوحة',
            'phone' => '01012345598',
            'phone_country' => 'EG',
        ]);
        $areaId = RentalArea::query()->firstOrFail()->id;
        $activeRequest = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => $areaId,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        $successfulRequest = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => $areaId,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        app(RequestService::class)->close($manager, Department::Rental, $successfulRequest->id, ['outcome' => 'successful']);
        $unsuccessfulRequest = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => $areaId,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        $closeReason = RentalRequestCloseReason::query()->where('is_active', true)->firstOrFail();
        app(RequestService::class)->close($manager, Department::Rental, $unsuccessfulRequest->id, [
            'outcome' => 'unsuccessful',
            'outcome_reason_id' => $closeReason->id,
        ]);

        Livewire::actingAs($manager)
            ->withQueryParams(['filters' => ['status' => ['value' => RequestStatus::Active->value]]])
            ->test(ListRentalRequests::class)
            ->assertCanSeeTableRecords([$activeRequest])
            ->assertCanNotSeeTableRecords([$successfulRequest, $unsuccessfulRequest]);

        Livewire::actingAs($manager)
            ->withQueryParams(['filters' => ['status' => ['value' => RequestStatus::Closed->value]]])
            ->test(ListRentalRequests::class)
            ->assertTableColumnFormattedStateSet('stage', 'صفقة ناجحة', $successfulRequest)
            ->assertTableColumnFormattedStateSet('stage', 'صفقة غير ناجحة', $unsuccessfulRequest)
            ->assertSee('صفقة ناجحة')
            ->assertSee('صفقة غير ناجحة');
    }

    public function test_request_forms_require_location_and_follow_up_and_unsuccessful_close_reason(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل تحقق الواجهة',
            'phone' => '01012345563',
            'phone_country' => 'EG',
        ]);

        Livewire::actingAs($manager)
            ->test(CreateRentalRequest::class)
            ->fillForm([
                'customer_id' => $customer->id,
                'owner_user_id' => $manager->id,
                'next_follow_up_at' => now()->addDay()->toDateTimeString(),
            ])
            ->call('create')
            ->assertHasFormErrors(['area_id' => 'required']);

        Livewire::actingAs($manager)
            ->test(CreateRentalRequest::class)
            ->fillForm([
                'customer_id' => $customer->id,
                'area_id' => RentalArea::query()->firstOrFail()->id,
                'owner_user_id' => $manager->id,
            ])
            ->call('create')
            ->assertHasFormErrors(['next_follow_up_at' => 'required']);

        $request = $this->createRentalRequest($manager);
        Livewire::actingAs($manager)
            ->test(ListRentalRequests::class)
            ->callAction(TestAction::make('close')->table($request), [
                'outcome' => 'unsuccessful',
            ])
            ->assertHasTableActionErrors(['outcome_reason_id' => 'required']);

        $this->assertDatabaseHas('rental_requests', [
            'id' => $request->id,
            'status' => 'active',
        ]);
    }

    public function test_manager_can_manage_resale_reference_lists_through_list_actions(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        Livewire::actingAs($manager)
            ->test(ListResaleAreas::class)
            ->callAction(TestAction::make('createArea'), [
                'governorate' => 'الجيزة',
                'name' => 'منطقة إعادة بيع من الواجهة',
            ])
            ->assertHasNoActionErrors();

        $area = ResaleArea::query()->where('name', 'منطقة إعادة بيع من الواجهة')->sole();
        $customer = app(CustomerService::class)->create($manager, Department::Resale, [
            'name' => 'مشتري منطقة إعادة بيع',
            'phone' => '01012345564',
            'phone_country' => 'EG',
        ]);

        Livewire::actingAs($manager)
            ->test(CreateResaleRequest::class)
            ->fillForm([
                'customer_id' => $customer->id,
                'area_id' => $area->id,
                'owner_user_id' => $manager->id,
                'next_follow_up_at' => now()->addDay()->toDateTimeString(),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::actingAs($manager)
            ->test(ListResaleCloseReasons::class)
            ->callAction(TestAction::make('addCloseReason'), ['name' => 'تصنيف إعادة بيع من الواجهة'])
            ->assertHasNoActionErrors();

        $reason = ResaleRequestCloseReason::query()->where('name', 'تصنيف إعادة بيع من الواجهة')->sole();
        $page = Livewire::actingAs($manager)->test(ListResaleCloseReasons::class);

        $page->callAction(TestAction::make('rename')->table($reason), ['name' => 'تصنيف إعادة بيع معدل'])
            ->assertHasNoTableActionErrors();

        $reason->refresh();
        $page->callAction(TestAction::make('deactivate')->table($reason))
            ->assertHasNoTableActionErrors();
        $this->assertFalse((bool) $reason->fresh()->is_active);

        $page->callAction(TestAction::make('activate')->table($reason))
            ->assertHasNoTableActionErrors();
        $this->assertTrue((bool) $reason->fresh()->is_active);

        $page->callAction(TestAction::make('deleteReason')->table($reason))
            ->assertHasNoTableActionErrors();
        $this->assertDatabaseMissing('resale_request_close_reasons', ['id' => $reason->id]);

        $page->callAction(TestAction::make('addCloseReason'), ['name' => 'تصنيف مرتبط بطلب'])
            ->assertHasNoActionErrors();
        $usedReason = ResaleRequestCloseReason::query()->where('name', 'تصنيف مرتبط بطلب')->sole();
        $resaleRequest = ResaleRequest::query()->sole();

        Livewire::actingAs($manager)
            ->test(ListResaleRequests::class)
            ->callAction(TestAction::make('close')->table($resaleRequest), [
                'outcome' => 'unsuccessful',
                'outcome_reason_id' => $usedReason->id,
                'outcome_reason_text' => 'سبب إغلاق مرتبط بالطلب',
            ])
            ->assertHasNoTableActionErrors();

        $page->assertActionHidden(TestAction::make('deleteReason')->table($usedReason));

        $employee = User::factory()->create(['is_company_manager' => false]);
        $employee->departmentMemberships()->create(['department' => Department::Resale]);

        $this->actingAs($employee)
            ->get('/admin/resale-areas')
            ->assertForbidden();
        $this->actingAs($employee)
            ->get('/admin/resale-close-reasons')
            ->assertForbidden();
    }

    private function createRentalRequest(User $actor): object
    {
        $customer = app(CustomerService::class)->create($actor, Department::Rental, [
            'name' => 'عميل اختبار الواجهة',
            'phone' => $actor->is_company_manager ? '01012345551' : '01012345552',
            'phone_country' => 'EG',
        ]);

        return app(RequestService::class)->create($actor, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
    }

    private function createResaleRequest(User $actor): object
    {
        $customer = app(CustomerService::class)->create($actor, Department::Resale, [
            'name' => 'مشتري عرض الواجهة',
            'phone' => '01012345555',
            'phone_country' => 'EG',
        ]);

        return app(RequestService::class)->create($actor, Department::Resale, [
            'customer_id' => $customer->id,
            'area_id' => ResaleArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
    }

    public function test_view_pages_expose_header_actions_and_refresh_state_reactively(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $rentalRequest = $this->createRentalRequest($manager);

        Livewire::actingAs($manager)
            ->test(ViewRentalRequest::class, ['record' => $rentalRequest->id])
            ->assertActionVisible('pause')
            ->assertActionHidden('resume')
            ->callAction('pause', [
                'pause_reason' => 'انتظار رد العميل',
                'resume_at' => now()->addDays(7)->toDateTimeString(),
                'resume_follow_up_at' => now()->addDays(8)->toDateTimeString(),
            ])
            ->assertHasNoActionErrors()
            ->assertActionHidden('pause')
            ->assertActionVisible('resume');

        $this->assertSame(RequestStatus::Paused, $rentalRequest->fresh()->status);

        $resaleRequest = $this->createResaleRequest($manager);

        Livewire::actingAs($manager)
            ->test(ViewResaleRequest::class, ['record' => $resaleRequest->id])
            ->assertActionVisible('pause')
            ->assertActionHidden('resume')
            ->callAction('pause', [
                'pause_reason' => 'انتظار رد العميل',
                'resume_at' => now()->addDays(7)->toDateTimeString(),
                'resume_follow_up_at' => now()->addDays(8)->toDateTimeString(),
            ])
            ->assertHasNoActionErrors()
            ->assertActionHidden('pause')
            ->assertActionVisible('resume');

        $this->assertSame(RequestStatus::Paused, $resaleRequest->fresh()->status);
    }

    public function test_rental_and_resale_requests_table_can_be_searched_by_customer_phone_via_description(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $rentalRequest = $this->createRentalRequest($manager);
        $phone = $rentalRequest->customer->phone_e164;

        Livewire::actingAs($manager)
            ->test(ListRentalRequests::class)
            ->searchTable($phone)
            ->assertCanSeeTableRecords([$rentalRequest]);

        $resaleRequest = $this->createResaleRequest($manager);
        $resalePhone = $resaleRequest->customer->phone_e164;

        Livewire::actingAs($manager)
            ->test(ListResaleRequests::class)
            ->searchTable($resalePhone)
            ->assertCanSeeTableRecords([$resaleRequest]);
    }

    public function test_rental_requests_table_can_be_filtered_by_owner(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $owner = User::factory()->create(['is_company_manager' => false]);
        $owner->departmentMemberships()->create(['department' => Department::Rental]);

        $managerRequest = $this->createRentalRequest($manager);
        $ownerRequest = app(RequestService::class)->create($owner, Department::Rental, [
            'customer_id' => app(CustomerService::class)->create($owner, Department::Rental, [
                'name' => 'عميل المالك',
                'phone' => '01012345553',
                'phone_country' => 'EG',
            ])->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        Livewire::actingAs($manager)
            ->test(ListRentalRequests::class)
            ->filterTable('owner_id', $owner->id)
            ->assertCanSeeTableRecords([$ownerRequest])
            ->assertCanNotSeeTableRecords([$managerRequest]);
    }

    public function test_manager_can_manage_customer_follow_up_resource(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل صفحة المتابعة',
            'phone' => '01012345599',
            'phone_country' => 'EG',
        ]);
        $request = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        app(RequestService::class)->close($manager, Department::Rental, $request->id, ['outcome' => 'successful']);
        app(DealService::class)->createFromRequest($manager, Department::Rental, $request->id, [
            'deal_date' => now()->toDateString(),
            'agreed_total_value' => 200000,
            'currency' => 'EGP',
            'rental_term' => 'monthly',
            'rental_term_count' => 1,
            'payment_schedule' => 'monthly',
        ]);

        $customerFollowUp = RentalCustomerFollowUp::query()->where('customer_id', $customer->id)->sole();

        Livewire::actingAs($manager)
            ->test(ListRentalCustomerFollowUps::class)
            ->assertCanSeeTableRecords([$customerFollowUp])
            ->callAction(TestAction::make('recordCustomerFollowUpActivity')->table($customerFollowUp), [
                'channel' => 'phone',
                'occurred_at' => now()->subMinute()->toDateTimeString(),
                'result' => 'متابعة دورية عبر صفحة متابعة العميل',
                'next_follow_up_at' => now()->addMonths(2)->toDateTimeString(),
            ])
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('rental_aftercare_activities', [
            'aftercare_id' => $customerFollowUp->id,
            'channel' => 'phone',
            'result' => 'متابعة دورية عبر صفحة متابعة العميل',
        ]);
    }

    public function test_table_persists_filters_and_cleared_filters_in_session(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل تذكر الفلاتر',
            'phone' => '01012349988',
            'phone_country' => 'EG',
        ]);

        $areaId = RentalArea::query()->firstOrFail()->id;

        $activeRequest = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => $areaId,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        $closedRequest = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => $areaId,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);
        app(RequestService::class)->close($manager, Department::Rental, $closedRequest->id, [
            'outcome' => 'successful',
        ]);

        Livewire::actingAs($manager)
            ->test(ListRentalRequests::class)
            ->filterTable('status', RequestStatus::Active->value)
            ->assertCanSeeTableRecords([$activeRequest])
            ->assertCanNotSeeTableRecords([$closedRequest]);

        // Re-mounting the page in the same session should keep the active filter applied.
        Livewire::actingAs($manager)
            ->test(ListRentalRequests::class)
            ->assertCanSeeTableRecords([$activeRequest])
            ->assertCanNotSeeTableRecords([$closedRequest])
            ->resetTableFilters()
            ->assertCanSeeTableRecords([$activeRequest, $closedRequest]);

        // Re-mounting after resetting filters should remember that filters were cleared.
        Livewire::actingAs($manager)
            ->test(ListRentalRequests::class)
            ->assertCanSeeTableRecords([$activeRequest, $closedRequest]);
    }

    public function test_tables_use_global_pagination_options_from_10_to_500(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        foreach ([ListRentalRequests::class, ListRentalCustomers::class] as $pageClass) {
            $component = Livewire::actingAs($manager)->test($pageClass);
            $this->assertSame([10, 25, 50, 100, 250, 500], $component->instance()->getTable()->getPaginationPageOptions());
        }
    }
}
