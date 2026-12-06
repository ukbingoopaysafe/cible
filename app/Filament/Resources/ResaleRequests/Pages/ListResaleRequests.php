<?php

namespace App\Filament\Resources\ResaleRequests\Pages;

use App\Enums\Department;
use App\Filament\Resources\ResaleRequests\ResaleRequestResource;
use App\Models\ResaleRequestReassignment;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListResaleRequests extends ListRecords
{
    protected static string $resource = ResaleRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('إضافة طلب بيع'),
        ];
    }

    /** @return array<string, Tab> */
    public function getTabs(): array
    {
        $actor = auth()->user();
        if (! $actor instanceof User || ! $actor->canManageDepartment(Department::Resale)) {
            return [];
        }

        return [
            'all' => Tab::make('الكل'),
            'pending_reassignments' => Tab::make('طلبات نقل معلقة')
                ->badge(fn (): int => ResaleRequestReassignment::query()->where('status', 'pending')->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->whereHas('reassignments', fn (Builder $q): Builder => $q->where('status', 'pending'))),
        ];
    }
}
