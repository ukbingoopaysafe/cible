<?php

namespace App\Filament\Resources\RentalFollowUpInPeriod;

use App\Enums\Department;
use App\Filament\Resources\RentalFollowUpInPeriod\Pages\ListRentalFollowUpInPeriod;
use App\Filament\Support\CustomerFollowUpResource;
use App\Models\RentalCustomerFollowUp;
use Filament\Resources\Pages\PageRegistration;

class RentalFollowUpInPeriodResource extends CustomerFollowUpResource
{
    protected static ?string $model = RentalCustomerFollowUp::class;

    protected static ?string $slug = 'rental-follow-up-in-period';

    protected static ?string $modelLabel = 'عميل في فترة الإيجار';

    protected static ?string $pluralModelLabel = 'العملاء في فترة الإيجار';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static string|\UnitEnum|null $navigationGroup = 'متابعة عملاء الإيجار';

    protected static ?int $navigationSort = 2;

    public static function department(): Department
    {
        return Department::Rental;
    }

    protected static function fixedCategoryFilter(): ?string
    {
        return 'in_rental_period';
    }

    /** @return array<string, PageRegistration> */
    public static function getPages(): array
    {
        return [
            'index' => ListRentalFollowUpInPeriod::route('/'),
        ];
    }
}
