<?php

namespace App\Filament\Resources\RentalRequests\Pages;

use App\Enums\Department;
use App\Filament\Resources\RentalRequests\RentalRequestResource;
use App\Models\RentalRequestReassignment;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListRentalRequests extends ListRecords
{
    protected static string $resource = RentalRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('إضافة طلب إيجار'),
        ];
    }

    /** @return array<string, Tab> */
    public function getTabs(): array
    {
        $actor = auth()->user();
        if (! $actor instanceof User || ! $actor->canManageDepartment(Department::Rental)) {
            return [];
        }

        return [
            'all' => Tab::make('الكل'),
            'pending_reassignments' => Tab::make('طلبات نقل معلقة')
                ->badge(fn (): int => RentalRequestReassignment::query()->where('status', 'pending')->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereHas('reassignments', fn (Builder $q): Builder => $q->where('status', 'pending'))),
        ];
    }
}
