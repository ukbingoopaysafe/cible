<?php

namespace App\Filament\Support;

use App\Enums\Department;
use App\Models\User;
use App\Notifications\WorkflowEventNotification;
use Filament\Actions\Action;
use Filament\Notifications\Livewire\DatabaseNotifications;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Notifications\DatabaseNotification;

class DepartmentScopedDatabaseNotifications extends DatabaseNotifications
{
    public ?string $lastSeenNotificationAt = null;

    /** @var list<string> */
    public array $toastedNotificationIds = [];

    public function mount(): void
    {
        $this->lastSeenNotificationAt = now()->toDateTimeString();
        $this->toastedNotificationIds = (clone $this->getUnreadNotificationsQuery())
            ->where('type', WorkflowEventNotification::class)
            ->latest('created_at')
            ->limit(25)
            ->pluck('id')
            ->map(static fn ($id): string => (string) $id)
            ->all();
    }

    public function render(): View
    {
        $this->dispatchNewWorkflowToasts();

        return parent::render();
    }

    private function dispatchNewWorkflowToasts(): void
    {
        if ($this->lastSeenNotificationAt === null) {
            return;
        }

        $newNotifications = (clone $this->getUnreadNotificationsQuery())
            ->where('type', WorkflowEventNotification::class)
            ->where('created_at', '>=', $this->lastSeenNotificationAt)
            ->when(
                $this->toastedNotificationIds !== [],
                fn (Builder $query): Builder => $query->whereNotIn('id', $this->toastedNotificationIds),
            )
            ->orderBy('created_at')
            ->limit(5)
            ->get();

        if ($newNotifications->isEmpty()) {
            return;
        }

        foreach ($newNotifications as $notification) {
            if (! $notification instanceof DatabaseNotification) {
                continue;
            }

            $data = is_array($notification->data) ? $notification->data : [];
            $title = (string) ($data['title'] ?? 'إشعار جديد');
            $body = (string) ($data['body'] ?? '');
            $url = $data['actions'][0]['url'] ?? null;

            $toast = Notification::make()
                ->title($title)
                ->body($body)
                ->info();

            if (is_string($url) && $url !== '') {
                $toast->actions([
                    Action::make('open')
                        ->label('عرض')
                        ->url($url),
                ]);
            }

            $toast->send();
            $this->toastedNotificationIds[] = (string) $notification->getKey();
            $this->lastSeenNotificationAt = $notification->created_at?->toDateTimeString() ?? $this->lastSeenNotificationAt;
        }

        $this->toastedNotificationIds = array_slice($this->toastedNotificationIds, -50);
    }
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
