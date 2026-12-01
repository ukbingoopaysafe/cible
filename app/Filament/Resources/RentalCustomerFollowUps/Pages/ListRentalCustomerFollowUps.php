<?php

namespace App\Filament\Resources\RentalCustomerFollowUps\Pages;

use App\Filament\Resources\RentalCustomerFollowUps\RentalCustomerFollowUpResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListRentalCustomerFollowUps extends ListRecords
{
    protected static string $resource = RentalCustomerFollowUpResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    /** @return array<string, Tab> */
    public function getTabs(): array
    {
        return [
            'all' => Tab::make('الكل'),
            'rented_completed' => Tab::make('العملاء المستأجرة')
                ->modifyQueryUsing(fn (Builder $query): Builder => RentalCustomerFollowUpResource::applyCategoryFilter($query, 'rented_completed')),
            'unsuccessful' => Tab::make('العملاء اللي لم يتم التأجير لهم')
                ->modifyQueryUsing(fn (Builder $query): Builder => RentalCustomerFollowUpResource::applyCategoryFilter($query, 'unsuccessful')),
            'in_rental_period' => Tab::make('العملاء في فترة الإيجار')
                ->modifyQueryUsing(fn (Builder $query): Builder => RentalCustomerFollowUpResource::applyCategoryFilter($query, 'in_rental_period')),
            'legacy_without_request' => Tab::make('العملاء بدون طلب')
                ->modifyQueryUsing(fn (Builder $query): Builder => RentalCustomerFollowUpResource::applyCategoryFilter($query, 'legacy_without_request')),
        ];
    }
}
