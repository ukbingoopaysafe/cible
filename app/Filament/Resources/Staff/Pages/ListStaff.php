<?php

namespace App\Filament\Resources\Staff\Pages;

use App\Filament\Resources\Staff\StaffResource;
use App\Models\User;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListStaff extends ListRecords
{
    protected static string $resource = StaffResource::class;

    protected function getHeaderActions(): array
    {
        return [StaffResource::createEmployeeAction()];
    }

    /** @return array<string, Tab> */
    public function getTabs(): array
    {
        return [
            'all' => Tab::make('الكل'),
            'active' => Tab::make('نشطون')
                ->badge(fn (): int => User::query()->where('is_active', true)->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_active', true)),
            'inactive' => Tab::make('معطلون')
                ->badge(fn (): int => User::query()->where('is_active', false)->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_active', false)),
            'managers' => Tab::make('المديرون')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_company_manager', true)),
            'employees' => Tab::make('الموظفون')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_company_manager', false)),
        ];
    }
}
