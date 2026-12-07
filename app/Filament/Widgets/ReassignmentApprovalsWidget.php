<?php

namespace App\Filament\Widgets;

use App\Enums\Department;
use App\Filament\Resources\RentalRequests\RentalRequestResource;
use App\Filament\Resources\ResaleRequests\ResaleRequestResource;
use App\Filament\Support\FilamentValidationHandler;
use App\Models\RentalRequestReassignment;
use App\Models\ResaleRequestReassignment;
use App\Models\User;
use App\Services\RequestService;
use App\Support\DateTimePresenter;
use App\Support\RecordCode;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Widgets\Widget;
use Illuminate\Support\Collection;

class ReassignmentApprovalsWidget extends Widget implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    protected string $view = 'filament.widgets.reassignment-approvals-widget';

    protected static bool $isDiscovered = false;

    protected int|string|array $columnSpan = 'full';

    public string $statusFilter = 'pending';

    public static function canView(): bool
    {
        return auth()->user() instanceof User;
    }

    public function setStatusFilter(string $status): void
    {
        if (in_array($status, ['pending', 'approved', 'rejected', 'cancelled', 'all'], true)) {
            $this->statusFilter = $status;
        }
    }

    public function tabsSchema(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('reassignmentTabs')
                    ->livewireProperty('statusFilter')
                    ->tabPanels(false)
                    ->contained(false)
                    ->tabs([
                        Tab::make('معلقة')
                            ->key('pending')
                            ->badge(fn (): int => $this->pendingCount)
                            ->badgeColor('warning'),
                        Tab::make('معتمدة')
                            ->key('approved'),
                        Tab::make('مرفوضة')
                            ->key('rejected'),
                        Tab::make('ملغاة')
                            ->key('cancelled'),
                        Tab::make('الكل')
                            ->key('all'),
                    ]),
            ]);
    }

    /** @return Collection<int, array<string, mixed>> */
    public function getRowsProperty(): Collection
    {
        $actor = auth()->user();
        if (! $actor instanceof User) {
            return collect();
        }

        $isManager = (bool) $actor->is_company_manager;
        $rows = collect();

        foreach ([
            [Department::Rental, RentalRequestReassignment::class, RentalRequestResource::class],
            [Department::Resale, ResaleRequestReassignment::class, ResaleRequestResource::class],
        ] as [$department, $modelClass, $resourceClass]) {
            if (! $actor->canWorkInDepartment($department)) {
                continue;
            }

            $query = $modelClass::query()
                ->with(['request.customer', 'requester', 'fromUser', 'target', 'decider'])
                ->when(! $isManager, fn ($q) => $q->where('requested_by', $actor->id))
                ->when($this->statusFilter !== 'all', fn ($q) => $q->where('status', $this->statusFilter))
                ->latest('id')
                ->limit(50);

            foreach ($query->get() as $reassignment) {
                $request = $reassignment->request;
                $rows->push([
                    'id' => (int) $reassignment->id,
                    'department' => $department,
                    'department_value' => $department->value,
                    'department_label' => $department->label(),
                    'request_id' => (int) $reassignment->request_id,
                    'request_code' => RecordCode::request($department, $reassignment->request_id) ?? '#'.$reassignment->request_id,
                    'request_url' => $request ? $resourceClass::getUrl('view', ['record' => $request]) : null,
                    'customer_name' => $request?->customer?->name ?? 'بدون عميل مسجل',
                    'requester_name' => $reassignment->requester?->name ?? '—',
                    'from_user_name' => $reassignment->fromUser?->name ?? '—',
                    'to_user_name' => $reassignment->target?->name ?? '—',
                    'reason' => (string) $reassignment->reason,
                    'decision_reason' => $reassignment->decision_reason,
                    'status' => (string) $reassignment->status,
                    'created_at' => $reassignment->created_at,
                    'can_decide' => $isManager && $reassignment->status === 'pending',
                    'can_cancel' => ! $isManager && (int) $reassignment->requested_by === (int) $actor->id && $reassignment->status === 'pending',
                ]);
            }
        }

        return $rows->sortByDesc(fn (array $row): int => $row['created_at']?->getTimestamp() ?? 0)->values();
    }

    public function getPendingCountProperty(): int
    {
        $actor = auth()->user();
        if (! $actor instanceof User) {
            return 0;
        }

        $isManager = (bool) $actor->is_company_manager;
        $total = 0;

        foreach ([
            [Department::Rental, RentalRequestReassignment::class],
            [Department::Resale, ResaleRequestReassignment::class],
        ] as [$department, $modelClass]) {
            if (! $actor->canWorkInDepartment($department)) {
                continue;
            }

            $total += $modelClass::query()
                ->where('status', 'pending')
                ->when(! $isManager, fn ($q) => $q->where('requested_by', $actor->id))
                ->count();
        }

        return $total;
    }

    public function approveAction(): Action
    {
        return Action::make('approve')
            ->label('موافقة')
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->link()
            ->size('sm')
            ->requiresConfirmation()
            ->modalHeading('الموافقة على طلب تغيير المسؤول')
            ->modalDescription('سيتم نقل مسؤولية الطلب إلى الموظف المقترح وإشعار الأطراف.')
            ->action(function (array $arguments): void {
                $actor = auth()->user();
                abort_unless($actor instanceof User, 403);
                $department = Department::from((string) ($arguments['department'] ?? ''));
                $requestId = (int) ($arguments['request_id'] ?? 0);

                FilamentValidationHandler::run(
                    fn () => app(RequestService::class)->decideReassignment($actor, $department, $requestId, true),
                    errorTitle: 'تعذر اعتماد طلب تغيير المسؤول',
                );
            })
            ->successNotificationTitle('تمت الموافقة على إعادة التعيين');
    }

    public function rejectAction(): Action
    {
        return Action::make('reject')
            ->label('رفض')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->link()
            ->size('sm')
            ->modalHeading('رفض طلب تغيير المسؤول')
            ->modalDescription('اكتب سبب الرفض ليظهر لمقدم الطلب.')
            ->schema([
                Textarea::make('decision_reason')
                    ->label('سبب الرفض')
                    ->rows(3)
                    ->maxLength(2000)
                    ->required(),
            ])
            ->action(function (array $data, array $arguments, Schema $schema): void {
                $actor = auth()->user();
                abort_unless($actor instanceof User, 403);
                $department = Department::from((string) ($arguments['department'] ?? ''));
                $requestId = (int) ($arguments['request_id'] ?? 0);

                FilamentValidationHandler::run(
                    fn () => app(RequestService::class)->decideReassignment(
                        $actor,
                        $department,
                        $requestId,
                        false,
                        $data['decision_reason'] ?? null,
                    ),
                    $schema,
                    'تعذر رفض طلب تغيير المسؤول',
                );
            })
            ->successNotificationTitle('تم رفض طلب إعادة التعيين');
    }

    public function cancelAction(): Action
    {
        return Action::make('cancel')
            ->label('إلغاء')
            ->icon('heroicon-o-x-mark')
            ->color('gray')
            ->link()
            ->size('sm')
            ->requiresConfirmation()
            ->modalHeading('إلغاء طلب تغيير المسؤول')
            ->action(function (array $arguments): void {
                $actor = auth()->user();
                abort_unless($actor instanceof User, 403);
                $department = Department::from((string) ($arguments['department'] ?? ''));
                $requestId = (int) ($arguments['request_id'] ?? 0);

                FilamentValidationHandler::run(
                    fn () => app(RequestService::class)->cancelReassignment($actor, $department, $requestId),
                    errorTitle: 'تعذر إلغاء طلب تغيير المسؤول',
                );
            })
            ->successNotificationTitle('تم إلغاء طلب إعادة التعيين');
    }

    public function formatCreatedAt(mixed $date): string
    {
        if (! $date) {
            return '—';
        }

        return app(DateTimePresenter::class)->formatDateTime($date);
    }
}
