<?php

namespace App\Filament\Resources\RentalFollowUpInPeriod\Pages;

use App\Filament\Resources\RentalFollowUpInPeriod\RentalFollowUpInPeriodResource;
use Filament\Resources\Pages\ListRecords;

class ListRentalFollowUpInPeriod extends ListRecords
{
    protected static string $resource = RentalFollowUpInPeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
