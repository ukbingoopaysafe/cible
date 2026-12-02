<?php

namespace App\Filament\Resources\RentalFollowUpRented\Pages;

use App\Filament\Resources\RentalFollowUpRented\RentalFollowUpRentedResource;
use Filament\Resources\Pages\ListRecords;

class ListRentalFollowUpRented extends ListRecords
{
    protected static string $resource = RentalFollowUpRentedResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
