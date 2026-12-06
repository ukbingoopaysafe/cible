<?php

namespace App\Filament\Resources\RentalCustomers\Pages;

use App\Enums\Department;
use App\Filament\Resources\RentalCustomers\RentalCustomerResource;
use App\Models\RentalCustomer;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListRentalCustomers extends ListRecords
{
    protected static string $resource = RentalCustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [RentalCustomerResource::createCustomerAction()];
    }

    /** @return array<string, Tab> */
    public function getTabs(): array
    {
        $canManageArchive = fn (): bool => auth()->user()?->canManageDepartment(Department::Rental) ?? false;

        return [
            'active' => Tab::make('النشطون')
                ->badge(fn (): int => RentalCustomer::query()->count())
                ->badgeColor('success'),
            'archived' => Tab::make('المؤرشفون')
                ->badge(fn (): int => RentalCustomer::onlyTrashed()->count())
                ->badgeColor('warning')
                ->visible($canManageArchive)
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->onlyTrashed()),
            'all' => Tab::make('الكل')
                ->visible($canManageArchive)
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->withTrashed()),
        ];
    }
}
