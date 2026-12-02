<?php

namespace App\Filament\Resources\RentalFollowUpUnsuccessful;

use App\Enums\Department;
use App\Filament\Resources\RentalFollowUpUnsuccessful\Pages\ListRentalFollowUpUnsuccessful;
use App\Filament\Support\CustomerFollowUpResource;
use App\Models\RentalCustomerFollowUp;
use Filament\Resources\Pages\PageRegistration;

class RentalFollowUpUnsuccessfulResource extends CustomerFollowUpResource
{
    protected static ?string $model = RentalCustomerFollowUp::class;

    protected static ?string $slug = 'rental-follow-up-unsuccessful';

    protected static ?string $modelLabel = 'عميل لم يتم التأجير له';

    protected static ?string $pluralModelLabel = 'العملاء اللي لم يتم التأجير لهم';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-x-circle';

    protected static string|\UnitEnum|null $navigationGroup = 'متابعة عملاء الإيجار';

    protected static ?int $navigationSort = 3;

    public static function department(): Department
    {
        return Department::Rental;
    }

    protected static function fixedCategoryFilter(): ?string
    {
        return 'unsuccessful';
    }

    /** @return array<string, PageRegistration> */
    public static function getPages(): array
    {
        return [
            'index' => ListRentalFollowUpUnsuccessful::route('/'),
        ];
    }
}
