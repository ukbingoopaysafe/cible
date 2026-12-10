<?php

namespace App\Services;

use App\Enums\Department;
use App\Enums\RequestStatus;
use App\Models\AuditEvent;
use App\Models\RentalCustomerFollowUp;
use App\Models\RentalRequest;
use App\Models\ResaleCustomerFollowUp;
use App\Models\ResaleRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StaffManagementService
{
    /** @return list<Department> */
    public function managedDepartments(User $actor): array
    {
        abort_unless($actor->is_company_manager, 403);

        return Department::cases();
    }

    public function createEmployee(User $actor, array $data): User
    {
        abort_unless($actor->is_company_manager, 403);
        if (isset($data['email']) && is_string($data['email'])) {
            $data['email'] = mb_strtolower(trim($data['email']));
        }
        $isManager = (bool) ($data['is_company_manager'] ?? false);
        $departments = $isManager ? [] : $this->validateDepartments($actor, $data['departments'] ?? []);

        $validated = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'avatar_url' => ['sometimes', 'nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
            'is_company_manager' => ['sometimes', 'boolean'],
            'can_add_rental_areas' => ['sometimes', 'boolean'],
        ])->validate();

        return DB::transaction(function () use ($actor, $validated, $departments, $isManager): User {
            $user = User::query()->create([
                'name' => trim($validated['name']),
                'email' => mb_strtolower(trim($validated['email'])),
                'avatar_url' => $validated['avatar_url'] ?? null,
                'password' => $validated['password'],
            ]);
            $user->is_company_manager = $isManager;
            $user->can_add_rental_areas = ! $isManager
                && (bool) ($validated['can_add_rental_areas'] ?? false);
            $user->save();

            if ($isManager) {
                $this->recordAudit($actor, Department::Rental, 'staff.manager_created', $user, null, [
                    'name' => $user->name,
                    'is_company_manager' => true,
                    'email_set' => true,
                ]);
            } else {
                foreach ($departments as $department) {
                    $user->departmentMemberships()->create(['department' => $department]);
                    $this->recordAudit($actor, $department, 'staff.employee_created', $user, null, [
                        'name' => $user->name,
                        'department_access' => true,
                        'email_set' => true,
                        'can_add_rental_areas' => $user->can_add_rental_areas,
                    ]);
                }
            }

            return $user;
        });
    }

    public function updateEmployee(User $actor, int $userId, array $data): User
    {
        abort_unless($actor->is_company_manager, 403);
        $managed = $this->managedDepartments($actor);
        $user = User::query()->with('departmentMemberships')->findOrFail($userId);

        if (isset($data['email']) && is_string($data['email'])) {
            $data['email'] = mb_strtolower(trim($data['email']));
        }

        if ($actor->is($user) && isset($data['is_company_manager']) && ! (bool) $data['is_company_manager']) {
            throw ValidationException::withMessages([
                'is_company_manager' => 'لا يمكنك إلغاء صلاحية المدير عن حسابك لتجنب فقدان صلاحية الوصول للإدارة.',
            ]);
        }

        $isManager = isset($data['is_company_manager'])
            ? (bool) $data['is_company_manager']
            : (bool) $user->is_company_manager;

        $beforeIsManager = (bool) $user->is_company_manager;
        $beforeDepartments = $beforeIsManager
            ? array_map(static fn (Department $department): string => $department->value, Department::cases())
            : $user->departmentMemberships
                ->map(static fn ($membership): string => $membership->department instanceof Department
                    ? $membership->department->value
                    : (string) $membership->department)
                ->all();

        $departments = $isManager
            ? []
            : $this->validateDepartments(
                $actor,
                array_key_exists('departments', $data) ? ($data['departments'] ?? []) : $beforeDepartments,
                allowEmpty: true,
            );
        $beforeAccess = array_map(Department::from(...), $beforeDepartments);
        $afterAccess = $isManager ? Department::cases() : $departments;
        $departmentsLosingAccess = array_values(array_filter(
            $beforeAccess,
            static fn (Department $department): bool => ! in_array($department, $afterAccess, true),
        ));

        $validated = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'avatar_url' => ['sometimes', 'nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6'],
            'is_company_manager' => ['sometimes', 'boolean'],
            'can_add_rental_areas' => ['sometimes', 'boolean'],
        ])->validate();

        $beforeName = $user->name;
        $beforeEmail = $user->email;
        $beforeCanAddRentalAreas = $user->can_add_rental_areas;
        $beforeAvatarUrl = $user->avatar_url;
        $passwordChanged = filled($validated['password'] ?? null);
        $emailChanged = $beforeEmail !== mb_strtolower(trim($validated['email']));
        $canAddRentalAreas = ! $isManager && (
            array_key_exists('can_add_rental_areas', $validated)
                ? (bool) $validated['can_add_rental_areas']
                : (bool) $user->can_add_rental_areas
        );

        return DB::transaction(function () use (
            $actor, $user, $validated, $departments, $managed, $isManager, $departmentsLosingAccess,
            $beforeName, $beforeEmail, $beforeIsManager, $beforeDepartments, $beforeCanAddRentalAreas,
            $beforeAvatarUrl, $canAddRentalAreas, $passwordChanged, $emailChanged
        ): User {
            $this->assertNoAssignedWorkWillBeOrphaned($user, $departmentsLosingAccess);

            $user->name = trim($validated['name']);
            $user->email = mb_strtolower(trim($validated['email']));
            $user->is_company_manager = $isManager;
            $user->can_add_rental_areas = $canAddRentalAreas;

            if (array_key_exists('avatar_url', $validated)) {
                $user->avatar_url = $validated['avatar_url'];
            }

            if ($passwordChanged) {
                $user->password = $validated['password'];
            }
            $user->save();

            if ($emailChanged || $passwordChanged) {
                $this->invalidateUserSessions($user);
            }

            $avatarChanged = $beforeAvatarUrl !== $user->avatar_url;

            if ($isManager) {
                $auditDepartment = $this->primaryAuditDepartment($user);
                $user->departmentMemberships()->delete();
                $before = [
                    'name' => $beforeName,
                    'is_company_manager' => $beforeIsManager,
                    'email_changed' => false,
                    'password_changed' => false,
                    'can_add_rental_areas' => $beforeCanAddRentalAreas,
                    'avatar_changed' => false,
                ];
                $after = [
                    'name' => $user->name,
                    'is_company_manager' => true,
                    'email_changed' => $emailChanged,
                    'password_changed' => $passwordChanged,
                    'can_add_rental_areas' => false,
                    'avatar_changed' => $avatarChanged,
                ];
                if ($before !== $after) {
                    $this->recordAudit($actor, $auditDepartment, 'staff.employee_updated', $user, $before, $after);
                }
            } else {
                foreach ($managed as $department) {
                    $membership = $user->departmentMemberships->firstWhere('department', $department);
                    if (in_array($department, $departments, true) && ! $membership) {
                        $user->departmentMemberships()->create(['department' => $department]);
                    } elseif (! in_array($department, $departments, true) && $membership) {
                        $membership->delete();
                    }
                }

                $assignedValues = array_map(static fn (Department $department): string => $department->value, $departments);
                if ($assignedValues === []) {
                    throw ValidationException::withMessages(['departments' => 'يجب أن يظل الموظف تابعًا لقسم واحد على الأقل.']);
                }

                foreach ($managed as $department) {
                    $hasBefore = in_array($department->value, $beforeDepartments, true);
                    $hasAfter = in_array($department->value, $assignedValues, true);
                    $before = [
                        'name' => $beforeName,
                        'department_access' => $hasBefore,
                        'is_company_manager' => $beforeIsManager,
                        'email_changed' => false,
                        'password_changed' => false,
                        'can_add_rental_areas' => $beforeCanAddRentalAreas,
                        'avatar_changed' => false,
                    ];
                    $after = [
                        'name' => $user->name,
                        'department_access' => $hasAfter,
                        'is_company_manager' => false,
                        'email_changed' => $emailChanged,
                        'password_changed' => $passwordChanged,
                        'can_add_rental_areas' => $user->can_add_rental_areas,
                        'avatar_changed' => $avatarChanged,
                    ];
                    if ($before !== $after) {
                        $this->recordAudit($actor, $department, 'staff.employee_updated', $user, $before, $after);
                    }
                }
            }

            return $user->refresh();
        });
    }

    public function setActiveStatus(User $actor, int $userId, bool $active): User
    {
        abort_unless($actor->is_company_manager, 403);
        $user = User::query()->with('departmentMemberships')->findOrFail($userId);

        if (! $active && $actor->is($user)) {
            throw ValidationException::withMessages([
                'is_active' => 'لا يمكنك تعطيل حسابك الحالي.',
            ]);
        }

        if ((bool) $user->is_active === $active) {
            return $user;
        }

        return DB::transaction(function () use ($actor, $user, $active): User {
            if (! $active) {
                $this->assertNoAssignedWorkWillBeOrphaned(
                    $user,
                    Department::cases(),
                    'is_active',
                    'لا يمكن تعطيل حساب الموظف قبل إعادة تعيين الطلبات غير المغلقة ومتابعات العملاء المسندة إليه.',
                );
            }

            $user->is_active = $active;
            $user->deactivated_at = $active ? null : now();
            $user->save();

            if (! $active) {
                $this->invalidateUserSessions($user);
            }

            $this->recordAudit(
                actor: $actor,
                department: $this->primaryAuditDepartment($user),
                event: $active ? 'staff.account_reactivated' : 'staff.account_deactivated',
                subject: $user,
                before: ['is_active' => ! $active],
                after: ['is_active' => $active],
            );

            return $user->refresh();
        });
    }

    public function disableMfa(User $actor, int $userId): User
    {
        abort_unless($actor->is_company_manager, 403);
        $user = User::query()->with('departmentMemberships')->findOrFail($userId);

        if (! $user->hasMultiFactorAuthentication()) {
            return $user;
        }

        return DB::transaction(function () use ($actor, $user): User {
            $user->disableMultiFactorAuthentication();

            $this->recordAudit(
                actor: $actor,
                department: $this->primaryAuditDepartment($user),
                event: 'staff.mfa_disabled',
                subject: $user,
                before: ['mfa_enabled' => true],
                after: ['mfa_enabled' => false],
            );

            return $user;
        });
    }

    /** @param array<string, mixed>|null $before @param array<string, mixed> $after */
    private function recordAudit(User $actor, Department $department, string $event, User $subject, ?array $before, array $after): void
    {
        AuditEvent::query()->create([
            'actor_user_id' => $actor->id,
            'department' => $department->value,
            'event_key' => $event,
            'subject_type' => $subject::class,
            'subject_id' => $subject->id,
            'before_values' => $before,
            'after_values' => $after,
            'reason' => null,
            'created_at' => now(),
        ]);
    }

    /** @return list<Department> */
    private function validateDepartments(User $actor, array $values, bool $allowEmpty = false): array
    {
        $managed = $this->managedDepartments($actor);
        $departments = collect($values)->map(function ($value): Department {
            if ($value instanceof Department) {
                return $value;
            }
            try {
                return Department::from((string) $value);
            } catch (\ValueError) {
                throw ValidationException::withMessages(['departments' => 'القسم المحدد غير صالح.']);
            }
        })->unique()->values()->all();

        $managedValues = array_map(fn (Department $department): string => $department->value, $managed);
        $departmentValues = array_map(fn (Department $department): string => $department->value, $departments);
        if ((! $allowEmpty && $departments === []) || array_diff($departmentValues, $managedValues) !== []) {
            throw ValidationException::withMessages(['departments' => 'اختر قسمًا واحدًا على الأقل من الأقسام التي تديرها.']);
        }

        return $departments;
    }

    private function invalidateUserSessions(User $user): void
    {
        $user->setRememberToken(Str::random(60));
        $user->save();

        if (Schema::hasTable('sessions')) {
            DB::table('sessions')->where('user_id', $user->getKey())->delete();
        }
    }

    private function primaryAuditDepartment(User $user): Department
    {
        $first = $user->departmentMemberships->first();
        if ($first && $first->department instanceof Department) {
            return $first->department;
        }

        return Department::Rental;
    }

    /** @param list<Department> $departments */
    private function assertNoAssignedWorkWillBeOrphaned(
        User $user,
        array $departments,
        string $errorField = 'departments',
        string $errorMessage = 'لا يمكن إزالة صلاحية قسم قبل إعادة تعيين الطلبات غير المغلقة ومتابعات العملاء المسندة للموظف.',
    ): void {
        foreach ($departments as $department) {
            [$requestClass, $followUpClass] = $department === Department::Rental
                ? [RentalRequest::class, RentalCustomerFollowUp::class]
                : [ResaleRequest::class, ResaleCustomerFollowUp::class];

            $hasOpenRequest = $requestClass::query()
                ->where('owner_user_id', $user->getKey())
                ->where('status', '!=', RequestStatus::Closed->value)
                ->exists();
            $hasCustomerFollowUp = $followUpClass::query()
                ->where('owner_user_id', $user->getKey())
                ->whereNotNull('category')
                ->exists();

            if ($hasOpenRequest || $hasCustomerFollowUp) {
                throw ValidationException::withMessages([
                    $errorField => $errorMessage,
                ]);
            }
        }
    }
}
