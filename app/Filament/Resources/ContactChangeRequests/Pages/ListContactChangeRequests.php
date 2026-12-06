<?php

namespace App\Filament\Resources\ContactChangeRequests\Pages;

use App\Enums\ContactChangeRequestStatus;
use App\Filament\Resources\ContactChangeRequests\ContactChangeRequestResource;
use App\Filament\Widgets\ReassignmentApprovalsWidget;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListContactChangeRequests extends ListRecords
{
    protected static string $resource = ContactChangeRequestResource::class;

    public function getTitle(): string
    {
        return auth()->user()?->is_company_manager ? 'الموافقات والمراجعات' : 'طلباتي';
    }

    protected function getHeaderWidgets(): array
    {
        return [
            ReassignmentApprovalsWidget::class,
        ];
    }

    /** @return array<string, Tab> */
    public function getTabs(): array
    {
        return [
            'pending' => Tab::make('معلقة')
                ->badge(fn (): int => ContactChangeRequestResource::getEloquentQuery()
                    ->where('status', ContactChangeRequestStatus::Pending->value)
                    ->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', ContactChangeRequestStatus::Pending->value)),
            'approved' => Tab::make('معتمدة')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', ContactChangeRequestStatus::Approved->value)),
            'rejected' => Tab::make('مرفوضة')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', ContactChangeRequestStatus::Rejected->value)),
            'cancelled' => Tab::make('ملغاة')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', ContactChangeRequestStatus::Cancelled->value)),
            'all' => Tab::make('الكل'),
        ];
    }
}
