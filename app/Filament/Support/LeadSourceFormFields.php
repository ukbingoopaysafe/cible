<?php

namespace App\Filament\Support;

use App\Enums\LeadSourceType;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

final class LeadSourceFormFields
{
    /**
     * @param class-string<\Illuminate\Database\Eloquent\Model> $sourceClass
     * @return array<int, Component>
     */
    public static function make(string $sourceClass, bool $editing = false): array
    {
        return [
            Hidden::make('lead_source_referrer_details_touched')->default(false),
            Hidden::make('lead_source_details_touched')->default(false),
            Hidden::make('lead_source_selection_changed')->default(false)->dehydrated(false),
            Select::make('lead_source_id')
                ->label('مصدر الوصول')
                ->options(fn (Get $get): array => $sourceClass::query()
                    ->where(function ($query) use ($editing, $get): void {
                        $query->where(function ($query): void {
                            $query->where('is_active', true)->whereIn('type', [
                                LeadSourceType::Awareness->value,
                                LeadSourceType::PersonReferral->value,
                                LeadSourceType::Other->value,
                            ]);
                        });
                        if ($editing && filled($get('lead_source_id'))) {
                            $query->orWhere($query->getModel()->getQualifiedKeyName(), $get('lead_source_id'));
                        }
                    })
                    ->orderBy('name')->pluck('name', 'id')->all())
                ->searchable()
                ->live()
                ->afterStateUpdated(function (Set $set): void {
                    $set('lead_source_other', null);
                    $set('lead_source_details_touched', false);
                    $set('lead_source_referrer_name', null);
                    $set('lead_source_referrer_unknown', false);
                    $set('lead_source_referrer_details_touched', false);
                    $set('lead_source_selection_changed', true);
                }),
            TextInput::make('lead_source_other')
                ->label(fn (Get $get): string => self::selectedLeadSourceType($sourceClass, $get) === LeadSourceType::Other
                    ? 'توضيح مصدر الوصول'
                    : 'المنصة أو تفاصيل مصدر الوصول')
                ->maxLength(255)
                ->visible(fn (Get $get): bool => self::selectedLeadSourceNeedsDetails($sourceClass, $get))
                ->required(function (Get $get) use ($sourceClass, $editing): bool {
                    if (! self::selectedLeadSourceNeedsDetails($sourceClass, $get)) {
                        return false;
                    }

                    $sourceType = self::selectedLeadSourceType($sourceClass, $get);

                    return ! $editing
                        || $sourceType === LeadSourceType::Other
                        || filled($get('lead_source_other'))
                        || (bool) $get('lead_source_selection_changed')
                        || (bool) $get('lead_source_details_touched');
                })
                ->dehydrated(fn (Get $get): bool => ! $editing
                    || self::selectedLeadSourceType($sourceClass, $get) === LeadSourceType::Other
                    || (bool) $get('lead_source_selection_changed')
                    || (bool) $get('lead_source_details_touched'))
                ->dehydratedWhenHidden()
                ->afterStateUpdated(function (Set $set): void {
                    $set('lead_source_details_touched', true);
                }),
            TextInput::make('lead_source_referrer_name')
                ->label('اسم الشخص المُحيل')
                ->maxLength(255)
                ->live(debounce: 400)
                ->visible(fn (Get $get): bool => self::selectedLeadSourceType($sourceClass, $get) === LeadSourceType::PersonReferral)
                ->dehydrated(fn (Get $get): bool => self::selectedLeadSourceType($sourceClass, $get) === LeadSourceType::PersonReferral && (! $editing || (bool) $get('lead_source_referrer_details_touched') || (bool) $get('lead_source_selection_changed')))
                ->dehydratedWhenHidden()
                ->afterStateUpdated(function ($state, Set $set): void {
                    if (filled($state)) {
                        $set('lead_source_referrer_unknown', false);
                    }
                    $set('lead_source_referrer_details_touched', true);
                }),
            Checkbox::make('lead_source_referrer_unknown')
                ->label('الاسم غير معروف')
                ->live()
                ->visible(fn (Get $get): bool => self::selectedLeadSourceType($sourceClass, $get) === LeadSourceType::PersonReferral)
                ->dehydrated(fn (Get $get): bool => self::selectedLeadSourceType($sourceClass, $get) === LeadSourceType::PersonReferral && (! $editing || (bool) $get('lead_source_referrer_details_touched') || (bool) $get('lead_source_selection_changed')))
                ->dehydratedWhenHidden()
                ->afterStateUpdated(function ($state, Set $set): void {
                    if ($state) {
                        $set('lead_source_referrer_name', null);
                    }
                    $set('lead_source_referrer_details_touched', true);
                }),
        ];
    }

    private static function selectedLeadSourceType(string $sourceClass, Get $get): ?LeadSourceType
    {
        if (blank($get('lead_source_id'))) {
            return null;
        }

        $type = $sourceClass::query()->whereKey($get('lead_source_id'))->value('type');

        if ($type instanceof LeadSourceType) {
            return $type;
        }

        return is_string($type) ? LeadSourceType::tryFrom($type) : null;
    }

    private static function selectedLeadSourceNeedsDetails(string $sourceClass, Get $get): bool
    {
        if (self::selectedLeadSourceType($sourceClass, $get) === LeadSourceType::Other) {
            return true;
        }

        if (blank($get('lead_source_id'))) {
            return false;
        }

        return (bool) $sourceClass::query()->whereKey($get('lead_source_id'))->value('requires_details');
    }
}
