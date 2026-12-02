<?php

namespace App\Filament\Resources\RentalFollowUpLegacy\Pages;

use App\Filament\Resources\RentalFollowUpLegacy\RentalFollowUpLegacyResource;
use Filament\Resources\Pages\ListRecords;

class ListRentalFollowUpLegacy extends ListRecords
{
    protected static string $resource = RentalFollowUpLegacyResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
