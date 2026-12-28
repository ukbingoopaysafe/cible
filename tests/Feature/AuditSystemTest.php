<?php

namespace Tests\Feature;

use App\Enums\Department;
use App\Filament\Resources\RentalAuditEvents\Pages\ListRentalAuditEvents;
use App\Filament\Support\AuditEventResource;
use App\Models\AuditEvent;
use App\Models\RentalArea;
use App\Models\RentalCustomer;
use App\Models\RentalRequest;
use App\Models\RentalRequestCloseReason;
use App\Models\User;
use App\Services\CustomerService;
use App\Services\RequestService;
use App\Support\RecordCode;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use LogicException;
use Tests\TestCase;

class AuditSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_events_are_immutable_against_updates_and_deletes(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $event = AuditEvent::query()->create([
            'actor_user_id' => $manager->id,
            'department' => Department::Rental->value,
            'event_key' => 'customer.created',
            'subject_type' => RentalCustomer::class,
            'subject_id' => 1,
            'before_values' => null,
            'after_values' => ['name' => 'عميل'],
            'created_at' => now(),
        ]);

        try {
            $event->update(['reason' => 'تلاعب']);
            $this->fail('AuditEvent update must throw LogicException.');
        } catch (LogicException) {
            $this->addToAssertionCount(1);
        }

        try {
            $event->delete();
            $this->fail('AuditEvent delete must throw LogicException.');
        } catch (LogicException) {
            $this->addToAssertionCount(1);
        }

        $this->assertDatabaseHas('audit_events', ['id' => $event->id]);
    }

    public function test_audit_resource_translates_all_events_subjects_stages_and_opens_details_modal(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $manager->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $customer = app(CustomerService::class)->create($manager, Department::Rental, [
            'name' => 'عميل تدقيق شامل',
            'phone' => '01012346677',
            'phone_country' => 'EG',
        ]);
        $request = app(RequestService::class)->create($manager, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        $stageEvent = AuditEvent::query()->create([
            'actor_user_id' => $manager->id,
            'department' => Department::Rental->value,
            'event_key' => 'request.stage_changed',
            'subject_type' => RentalRequest::class,
            'subject_id' => $request->id,
            'before_values' => ['from' => 'intake'],
            'after_values' => ['to' => 'recommendation'],
            'reason' => 'جاهز للترشيح',
            'created_at' => now(),
        ]);

        $carCreateEvent = AuditEvent::query()->create([
            'actor_user_id' => $manager->id,
            'department' => Department::Rental->value,
            'event_key' => 'request.created',
            'subject_type' => RentalRequest::class,
            'subject_id' => $request->id,
            'after_values' => [
                'stage' => 'unit_search',
                'car_stage' => 'car_intake',
                'service_type' => 'car',
            ],
            'created_at' => now(),
        ]);

        $archiveCustomerEvent = AuditEvent::query()->create([
            'actor_user_id' => $manager->id,
            'department' => Department::Rental->value,
            'event_key' => 'customer.archived',
            'subject_type' => RentalCustomer::class,
            'subject_id' => $customer->id,
            'before_values' => ['archived' => false],
            'after_values' => ['archived' => true],
            'created_at' => now(),
        ]);

        $areaEvent = AuditEvent::query()->create([
            'actor_user_id' => $manager->id,
            'department' => Department::Rental->value,
            'event_key' => 'area.archived',
            'subject_type' => RentalArea::class,
            'subject_id' => 7,
            'before_values' => ['name' => 'المعادي'],
            'after_values' => ['archived' => true],
            'created_at' => now(),
        ]);

        $closeReasonEvent = AuditEvent::query()->create([
            'actor_user_id' => $manager->id,
            'department' => Department::Rental->value,
            'event_key' => 'close_reason.created',
            'subject_type' => RentalRequestCloseReason::class,
            'subject_id' => 3,
            'before_values' => null,
            'after_values' => ['name' => 'سعر مرتفع'],
            'created_at' => now(),
        ]);

        foreach ([
            'area.created',
            'area.archived',
            'area.restored',
            'customer.archived',
            'customer.restored',
            'recommendation.updated',
            'customer_follow_up.owner_changed',
            'staff.manager_created',
            'staff.account_deactivated',
            'staff.account_reactivated',
            'staff.mfa_disabled',
        ] as $key) {
            $this->assertArrayHasKey($key, AuditEventResource::eventOptions());
        }

        Livewire::actingAs($manager)
            ->test(ListRentalAuditEvents::class)
            ->assertCanSeeTableRecords([$stageEvent, $carCreateEvent, $archiveCustomerEvent, $areaEvent, $closeReasonEvent])
            ->assertTableColumnFormattedStateSet('subject_id', 'طلب '.RecordCode::request(Department::Rental, $request->id), $stageEvent)
            ->assertTableColumnFormattedStateSet('subject_id', 'عميل '.RecordCode::customer(Department::Rental, $customer->id), $archiveCustomerEvent)
            ->assertTableColumnFormattedStateSet('subject_id', 'منطقة #7', $areaEvent)
            ->assertTableColumnFormattedStateSet('subject_id', 'تصنيف إغلاق #3', $closeReasonEvent)
            ->assertTableColumnFormattedStateSet('before_values', 'من: استقبال', $stageEvent)
            ->assertTableColumnFormattedStateSet('after_values', 'إلى: ترشيح', $stageEvent)
            ->assertTableColumnFormattedStateSet('after_values', 'مرحلة السيارة: استقبال، نوع الخدمة: تأجير سيارة', $carCreateEvent)
            ->assertSee('من: استقبال')
            ->assertSee('إلى: ترشيح')
            ->assertDontSee('—، —')
            ->assertSee('أرشفة عميل')
            ->assertSee('أرشفة منطقة')
            ->callAction(TestAction::make('viewDetails')->table($stageEvent))
            ->assertHasNoTableActionErrors();

        Livewire::actingAs($manager)
            ->test(ListRentalAuditEvents::class)
            ->callAction(TestAction::make('viewDetails')->table($carCreateEvent))
            ->assertSee('مرحلة السيارة: استقبال')
            ->assertSee('نوع الخدمة: تأجير سيارة')
            ->assertHasNoTableActionErrors();
    }

    public function test_employee_only_sees_their_own_audit_events_not_system_or_peer_events(): void
    {
        $employee = User::factory()->create(['is_company_manager' => false]);
        $employee->departmentMemberships()->create(['department' => Department::Rental]);
        $employee->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $peer = User::factory()->create(['is_company_manager' => false]);
        $peer->departmentMemberships()->create(['department' => Department::Rental]);

        $ownEvent = AuditEvent::query()->create([
            'actor_user_id' => $employee->id,
            'department' => Department::Rental->value,
            'event_key' => 'customer.created',
            'subject_type' => RentalCustomer::class,
            'subject_id' => 11,
            'created_at' => now(),
        ]);

        $peerEvent = AuditEvent::query()->create([
            'actor_user_id' => $peer->id,
            'department' => Department::Rental->value,
            'event_key' => 'customer.created',
            'subject_type' => RentalCustomer::class,
            'subject_id' => 12,
            'created_at' => now(),
        ]);

        $systemEvent = AuditEvent::query()->create([
            'actor_user_id' => null,
            'department' => Department::Rental->value,
            'event_key' => 'request.auto_resumed',
            'subject_type' => RentalRequest::class,
            'subject_id' => 13,
            'created_at' => now(),
        ]);

        Livewire::actingAs($employee)
            ->test(ListRentalAuditEvents::class)
            ->assertCanSeeTableRecords([$ownEvent])
            ->assertCanNotSeeTableRecords([$peerEvent, $systemEvent]);
    }
}
