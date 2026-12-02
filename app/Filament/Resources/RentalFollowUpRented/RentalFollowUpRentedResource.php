<?php

namespace App\Filament\Resources\RentalFollowUpRented;

use App\Enums\Department;
use App\Filament\Resources\RentalFollowUpRented\Pages\ListRentalFollowUpRented;
use App\Filament\Support\CustomerFollowUpResource;
use App\Models\RentalCustomerFollowUp;
use Filament\Resources\Pages\PageRegistration;

class RentalFollowUpRentedResource extends CustomerFollowUpResource
{
    protected static ?string $model = RentalCustomerFollowUp::class;

    protected static ?string $slug = 'rental-follow-up-rented';

    protected static ?string $modelLabel = 'عميل مستأجر';

    protected static ?string $pluralModelLabel = 'العملاء المستأجرة';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-check-badge';

    protected static string|\UnitEnum|null $navigationGroup = 'متابعة عملاء الإيجار';

    protected static ?int $navigationSort = 1;

    public static function department(): Department
    {
        return Department::Rental;
    }

    protected static function fixedCategoryFilter(): ?string
    {
        return 'rented_completed';
    }

    /** @return array<string, PageRegistration> */
    public static function getPages(): array
    {
        return [
            'index' => ListRentalFollowUpRented::route('/'),
        ];
    }
}
