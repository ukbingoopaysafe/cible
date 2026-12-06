<?php

namespace App\Filament\Resources\ResaleCustomers\Pages;

use App\Enums\Department;
use App\Filament\Resources\ResaleCustomers\ResaleCustomerResource;
use App\Models\ResaleCustomer;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListResaleCustomers extends ListRecords
{
    protected static string $resource = ResaleCustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [ResaleCustomerResource::createCustomerAction()];
    }

    /** @return array<string, Tab> */
    public function getTabs(): array
    {
        $canManageArchive = fn (): bool => auth()->user()?->canManageDepartment(Department::Resale) ?? false;

        return [
            'active' => Tab::make('النشطون')
                ->badge(fn (): int => ResaleCustomer::query()->count())
                ->badgeColor('success'),
            'archived' => Tab::make('المؤرشفون')
                ->badge(fn (): int => ResaleCustomer::onlyTrashed()->count())
                ->badgeColor('warning')
                ->visible($canManageArchive)
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->onlyTrashed()),
            'all' => Tab::make('الكل')
                ->visible($canManageArchive)
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->withTrashed()),
        ];
    }
}
