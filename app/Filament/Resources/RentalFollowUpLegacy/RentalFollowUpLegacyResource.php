<?php

namespace App\Filament\Resources\RentalFollowUpLegacy;

use App\Enums\Department;
use App\Filament\Resources\RentalFollowUpLegacy\Pages\ListRentalFollowUpLegacy;
use App\Filament\Support\CustomerFollowUpResource;
use App\Models\RentalCustomerFollowUp;
use Filament\Resources\Pages\PageRegistration;

class RentalFollowUpLegacyResource extends CustomerFollowUpResource
{
    protected static ?string $model = RentalCustomerFollowUp::class;

    protected static ?string $slug = 'rental-follow-up-legacy';

    protected static ?string $modelLabel = 'عميل بدون طلب';

    protected static ?string $pluralModelLabel = 'العملاء بدون طلب';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-plus';

    protected static string|\UnitEnum|null $navigationGroup = 'متابعة عملاء الإيجار';

    protected static ?int $navigationSort = 4;

    public static function department(): Department
    {
        return Department::Rental;
    }

    protected static function fixedCategoryFilter(): ?string
    {
        return 'legacy_without_request';
    }

    /** @return array<string, PageRegistration> */
    public static function getPages(): array
    {
        return [
            'index' => ListRentalFollowUpLegacy::route('/'),
        ];
    }
}
