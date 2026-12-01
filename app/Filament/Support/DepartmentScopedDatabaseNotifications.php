<?php

namespace App\Filament\Support;

use App\Enums\Department;
use App\Models\User;
use App\Notifications\WorkflowEventNotification;
use Filament\Notifications\Livewire\DatabaseNotifications;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class DepartmentScopedDatabaseNotifications extends DatabaseNotifications
{
    public function getNotificationsQuery(): Builder|Relation
    {
        $query = parent::getNotificationsQuery();
        $user = $this->getUser();

        if ($user instanceof User && $user->is_company_manager) {
            return $query;
        }

        $departments = $user instanceof User
            ? $user->departmentMemberships()
                ->pluck('department')
                ->map(static fn ($department): string => $department instanceof Department
                    ? $department->value
                    : (string) $department)
                ->all()
            : [];

        return $query->where(function (Builder $query) use ($departments): void {
            $query->where('type', '!=', WorkflowEventNotification::class);

            if ($departments !== []) {
                $query->orWhere(function (Builder $scoped) use ($departments): void {
                    $scoped->whereIn('data->workflow->department', $departments)
                        ->where(function (Builder $eventQuery): void {
                            $eventQuery->whereNull('data->workflow->event')
                                ->orWhereNotIn('data->workflow->event', [
                                    'request.follow_up.overdue',
                                    'request.reassignment.requested',
                                    'contact_change.requested',
                                ]);
                        });
                });
            }
        });
    }
}
