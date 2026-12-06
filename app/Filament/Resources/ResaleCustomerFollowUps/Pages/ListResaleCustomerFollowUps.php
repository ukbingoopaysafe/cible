<?php

namespace App\Filament\Resources\ResaleCustomerFollowUps\Pages;

use App\Enums\CustomerFollowUpCategory;
use App\Filament\Resources\ResaleCustomerFollowUps\ResaleCustomerFollowUpResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListResaleCustomerFollowUps extends ListRecords
{
    protected static string $resource = ResaleCustomerFollowUpResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    /** @return array<string, Tab> */
    public function getTabs(): array
    {
        return [
            'all' => Tab::make('الكل'),
            CustomerFollowUpCategory::Successful->value => Tab::make('تم البيع')
                ->modifyQueryUsing(fn (Builder $query): Builder => ResaleCustomerFollowUpResource::applyCategoryFilter($query, CustomerFollowUpCategory::Successful->value)),
            CustomerFollowUpCategory::Unsuccessful->value => Tab::make('لم يتم البيع')
                ->modifyQueryUsing(fn (Builder $query): Builder => ResaleCustomerFollowUpResource::applyCategoryFilter($query, CustomerFollowUpCategory::Unsuccessful->value)),
            CustomerFollowUpCategory::LegacyWithoutRequest->value => Tab::make('عميل بدون طلب')
                ->modifyQueryUsing(fn (Builder $query): Builder => ResaleCustomerFollowUpResource::applyCategoryFilter($query, CustomerFollowUpCategory::LegacyWithoutRequest->value)),
        ];
    }
}
