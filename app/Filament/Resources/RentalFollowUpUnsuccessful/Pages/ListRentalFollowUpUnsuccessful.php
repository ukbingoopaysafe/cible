<?php

namespace App\Filament\Resources\RentalFollowUpUnsuccessful\Pages;

use App\Filament\Resources\RentalFollowUpUnsuccessful\RentalFollowUpUnsuccessfulResource;
use Filament\Resources\Pages\ListRecords;

class ListRentalFollowUpUnsuccessful extends ListRecords
{
    protected static string $resource = RentalFollowUpUnsuccessfulResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
