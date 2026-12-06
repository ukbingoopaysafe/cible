<?php

namespace Tests\Feature;

use App\Enums\Department;
use App\Filament\Resources\Staff\Pages\ListStaff;
use App\Models\RentalArea;
use App\Models\User;
use App\Services\CustomerFollowUpService;
use App\Services\CustomerService;
use App\Services\RequestService;
use App\Services\StaffManagementService;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class StaffManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_create_another_company_manager_through_service(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $service = app(StaffManagementService::class);

        $newManager = $service->createEmployee($manager, [
            'name' => 'مدير جديد',
            'email' => 'new.manager@example.test',
            'password' => 'StrongManagerPass123!',
            'is_company_manager' => true,
        ]);

        $this->assertTrue($newManager->is_company_manager);
        $this->assertDatabaseHas('users', [
            'email' => 'new.manager@example.test',
            'is_company_manager' => true,
        ]);
        $this->assertDatabaseHas('audit_events', [
            'event_key' => 'staff.manager_created',
            'subject_id' => $newManager->id,
        ]);
    }

    public function test_manager_can_create_manager_through_filament_action(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);

        Livewire::actingAs($manager)
            ->test(ListStaff::class)
            ->callAction(TestAction::make('createEmployee'), [
                'name' => 'مدير عبر الواجهة',
                'email' => 'ui.manager@example.test',
                'password' => 'StrongPass123!',
                'is_company_manager' => 1,
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('users', [
            'email' => 'ui.manager@example.test',
            'is_company_manager' => true,
        ]);
    }

    public function test_manager_can_disable_mfa_for_user(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $targetUser = User::factory()->create([
            'is_company_manager' => true,
        ]);
        $targetUser->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $this->assertTrue($targetUser->fresh()->hasMultiFactorAuthentication());

        $service = app(StaffManagementService::class);
        $service->disableMfa($manager, $targetUser->id);

        $this->assertFalse($targetUser->fresh()->hasMultiFactorAuthentication());
        $this->assertNull($targetUser->fresh()->getAppAuthenticationSecret());
        $this->assertDatabaseHas('audit_events', [
            'event_key' => 'staff.mfa_disabled',
            'subject_id' => $targetUser->id,
        ]);
    }

    public function test_disable_mfa_artisan_command(): void
    {
        $user = User::factory()->create(['email' => 'mfa.user@example.test']);
        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $this->assertTrue($user->fresh()->hasMultiFactorAuthentication());

        $this->artisan('cible:mfa:disable', ['email' => 'mfa.user@example.test'])
            ->assertSuccessful();

        $this->assertFalse($user->fresh()->hasMultiFactorAuthentication());
    }

    public function test_manager_cannot_demote_themselves(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $service = app(StaffManagementService::class);

        $this->expectException(ValidationException::class);

        $service->updateEmployee($manager, $manager->id, [
            'name' => $manager->name,
            'email' => $manager->email,
            'is_company_manager' => false,
            'departments' => [Department::Rental->value],
        ]);
    }

    public function test_manager_can_grant_area_creation_to_resale_employee(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $service = app(StaffManagementService::class);

        $employee = $service->createEmployee($manager, [
            'name' => 'موظف إعادة بيع',
            'email' => 'resale.area.staff@example.test',
            'password' => 'StrongPass123456!',
            'departments' => [Department::Resale->value],
            'can_add_rental_areas' => true,
        ]);

        $this->assertTrue($employee->fresh()->can_add_rental_areas);
        $this->assertTrue($employee->fresh()->canManageAreas());

        $service->updateEmployee($manager, $employee->id, [
            'name' => 'موظف إعادة بيع معدل',
            'email' => 'resale.area.staff@example.test',
            'departments' => [Department::Resale->value],
            'can_add_rental_areas' => false,
        ]);

        $this->assertFalse($employee->fresh()->can_add_rental_areas);
        $this->assertFalse($employee->fresh()->canManageAreas());
    }

    public function test_manager_cannot_remove_department_access_while_employee_owns_an_open_request(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $staff = app(StaffManagementService::class)->createEmployee($manager, [
            'name' => 'موظف القسمين',
            'email' => 'both.departments@example.test',
            'password' => 'StrongPass123456!',
            'departments' => [Department::Rental->value, Department::Resale->value],
        ]);
        $customer = app(CustomerService::class)->create($staff, Department::Rental, [
            'name' => 'عميل الطلب المفتوح',
            'phone' => '01012345677',
            'phone_country' => 'EG',
        ]);
        $request = app(RequestService::class)->create($staff, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        try {
            app(StaffManagementService::class)->updateEmployee($manager, $staff->id, [
                'name' => $staff->name,
                'email' => $staff->email,
                'departments' => [Department::Resale->value],
            ]);

            $this->fail('Department access must remain until the employee’s open request is reassigned.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('departments', $exception->errors());
        }

        $this->assertTrue($staff->fresh()->canWorkInDepartment(Department::Rental));
        $this->assertDatabaseHas('rental_requests', [
            'id' => $request->id,
            'owner_user_id' => $staff->id,
        ]);
    }

    public function test_manager_cannot_remove_department_access_while_employee_owns_a_customer_follow_up_case(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $staff = app(StaffManagementService::class)->createEmployee($manager, [
            'name' => 'موظف المتابعة',
            'email' => 'follow-up.owner@example.test',
            'password' => 'StrongPass123456!',
            'departments' => [Department::Rental->value, Department::Resale->value],
        ]);
        $customer = app(CustomerService::class)->create($staff, Department::Rental, [
            'name' => 'عميل متابعة',
            'phone' => '01012345678',
            'phone_country' => 'EG',
        ]);
        app(CustomerFollowUpService::class)->startForCustomer($staff, Department::Rental, $customer->id);

        try {
            app(StaffManagementService::class)->updateEmployee($manager, $staff->id, [
                'name' => $staff->name,
                'email' => $staff->email,
                'departments' => [Department::Resale->value],
            ]);

            $this->fail('Department access must remain until the customer follow-up case is reassigned.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('departments', $exception->errors());
        }

        $this->assertTrue($staff->fresh()->canWorkInDepartment(Department::Rental));
        $this->assertDatabaseHas('rental_aftercare', [
            'customer_id' => $customer->id,
            'owner_user_id' => $staff->id,
        ]);
    }

    public function test_manager_can_deactivate_and_reactivate_employee_and_panel_access_is_revoked(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $staff = app(StaffManagementService::class)->createEmployee($manager, [
            'name' => 'موظف للتعطيل',
            'email' => 'offboard@example.test',
            'password' => 'StrongPass123456!',
            'departments' => [Department::Rental->value],
        ]);
        $staff->forceFill(['remember_token' => 'initial-token'])->save();

        $customer = app(CustomerService::class)->create($staff, Department::Rental, [
            'name' => 'عميل معطل',
            'phone' => '01012345679',
            'phone_country' => 'EG',
        ]);
        $request = app(RequestService::class)->create($staff, Department::Rental, [
            'customer_id' => $customer->id,
            'area_id' => RentalArea::query()->firstOrFail()->id,
            'next_follow_up_at' => now()->addDay()->toDateTimeString(),
        ]);

        try {
            app(StaffManagementService::class)->setActiveStatus($manager, $staff->id, false);
            $this->fail('Deactivation must be blocked while open requests are assigned.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('is_active', $exception->errors());
        }

        $replacement = app(StaffManagementService::class)->createEmployee($manager, [
            'name' => 'موظف بديل',
            'email' => 'replacement@example.test',
            'password' => 'StrongPass123456!',
            'departments' => [Department::Rental->value],
        ]);
        app(RequestService::class)->reassignDirectly($manager, Department::Rental, $request->id, $replacement->id, 'تسليم العهدة');

        $deactivated = app(StaffManagementService::class)->setActiveStatus($manager, $staff->id, false);
        $this->assertFalse($deactivated->is_active);
        $this->assertNotNull($deactivated->deactivated_at);
        $this->assertNotSame('initial-token', $deactivated->remember_token);
        $this->assertFalse($deactivated->canAccessPanel(Filament::getPanel('admin')));

        $reactivated = app(StaffManagementService::class)->setActiveStatus($manager, $staff->id, true);
        $this->assertTrue($reactivated->is_active);
        $this->assertNull($reactivated->deactivated_at);
        $this->assertTrue($reactivated->canAccessPanel(Filament::getPanel('admin')));
    }

    public function test_manager_cannot_deactivate_self(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);

        $this->expectException(ValidationException::class);

        app(StaffManagementService::class)->setActiveStatus($manager, $manager->id, false);
    }

    public function test_email_is_normalized_before_uniqueness_validation_and_password_change_rotates_token(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $staff = app(StaffManagementService::class)->createEmployee($manager, [
            'name' => 'موظف البريد',
            'email' => 'Unique.Staff@Example.Test',
            'password' => 'StrongPass123456!',
            'departments' => [Department::Rental->value],
        ]);
        $this->assertSame('unique.staff@example.test', $staff->email);
        $staff->forceFill(['remember_token' => 'old-remember-token'])->save();

        try {
            app(StaffManagementService::class)->createEmployee($manager, [
                'name' => 'مكرر',
                'email' => '  UNIQUE.STAFF@example.test ',
                'password' => 'StrongPass123456!',
                'departments' => [Department::Rental->value],
            ]);
            $this->fail('Duplicate normalized email should fail validation cleanly.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('email', $exception->errors());
        }

        $updated = app(StaffManagementService::class)->updateEmployee($manager, $staff->id, [
            'name' => 'موظف البريد',
            'email' => $staff->email,
            'password' => 'NewStrongPass999!',
        ]);
        $this->assertNotSame('old-remember-token', $updated->remember_token);
        $this->assertTrue($updated->canWorkInDepartment(Department::Rental));
    }

    public function test_staff_list_page_renders_with_tabs_filters_and_workload_counts(): void
    {
        $manager = User::factory()->create(['is_company_manager' => true]);
        $staff = app(StaffManagementService::class)->createEmployee($manager, [
            'name' => 'سارة الإيجار',
            'email' => 'sara.rental@example.test',
            'password' => 'StrongPass123456!',
            'departments' => [Department::Rental->value],
        ]);

        $this->actingAs($manager);

        Livewire::test(ListStaff::class)
            ->assertOk()
            ->assertSee('فريق العمل والصلاحيات')
            ->assertSee('سارة الإيجار')
            ->assertSee('طلبات الإيجار المفتوحة');
    }
}
