<?php

namespace App\Exports;

use App\Enums\CarRentalBudgetBasis;
use App\Enums\CarRentalDriverOption;
use App\Enums\CarRentalRequestStage;
use App\Enums\Department;
use App\Enums\FinishingLevel;
use App\Enums\FloorPreference;
use App\Enums\RentalFurnishingType;
use App\Enums\RentalRequestServiceType;
use App\Enums\RequestClientCategory;
use App\Enums\RequestOutcome;
use App\Enums\RequestStatus;
use App\Enums\RequestUnitType;
use App\Exports\Concerns\FormatsSpreadsheetData;
use App\Filament\Support\RequestFormSchema;
use App\Models\RentalRequest;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RentalRequestExporter extends Exporter
{
    use FormatsSpreadsheetData;

    protected static ?string $model = RentalRequest::class;

    public static function getColumns(): array
    {
        return [
            static::textColumn('customer.name', 'العميل'),
            ExportColumn::make('customer_primary_phone')
                ->label('هاتف العميل')
                ->state(fn (Model $record): ?string => $record->customer?->primaryPhone()?->phone_e164)
                ->formatStateUsing(fn (mixed $state): mixed => static::safeText($state)),
            ExportColumn::make('customer_additional_phones')
                ->label('أرقام هاتف العميل الإضافية')
                ->state(fn (Model $record): string => static::additionalPhones($record->customer?->phoneNumbers ?? []))
                ->formatStateUsing(fn (mixed $state): mixed => static::safeText($state)),
            ExportColumn::make('broker')->label('الوسيط')->state(fn (Model $record): ?string => $record->broker?->name ?? $record->broker_name_snapshot)->formatStateUsing(fn (mixed $state): mixed => static::safeText($state)),
            ExportColumn::make('broker_phone')->label('هاتف الوسيط')->state(fn (Model $record): ?string => static::primaryBrokerPhone($record))->formatStateUsing(fn (mixed $state): mixed => static::safeText($state)),
            ExportColumn::make('broker_additional_phones')->label('أرقام هاتف الوسيط الإضافية')->state(fn (Model $record): string => static::additionalPhones(static::brokerPhoneRecords($record)))->formatStateUsing(fn (mixed $state): mixed => static::safeText($state)),
            static::textColumn('owner.name', 'المسؤول'),
            static::textColumn('leadSource.name', 'مصدر الوصول'),
            static::textColumn('lead_source_other', 'تفصيل مصدر الوصول'),
            ExportColumn::make('lead_source_referrer_export')
                ->label('الشخص المُحيل')
                ->state(fn (Model $record): string => filled($record->lead_source_referrer_name)
                    ? (string) $record->lead_source_referrer_name
                    : ($record->lead_source_referrer_unknown ? 'غير معروف' : ''))
                ->formatStateUsing(fn (mixed $state): mixed => static::safeText($state)),
            static::textColumn('customer.leadSource.name', 'مصدر وصول العميل'),
            static::textColumn('area.governorate', 'المحافظة'),
            static::textColumn('area.name', 'المنطقة'),
            ExportColumn::make('service_type')->label('نوع الخدمة')->formatStateUsing(fn (mixed $state): string => RentalRequestServiceType::tryFrom(static::enumValue($state) ?? '')?->label() ?? RentalRequestServiceType::Property->label()),
            ExportColumn::make('contact_party')->label('جهة الاتصال')->formatStateUsing(fn (mixed $state): string => match (static::enumValue($state)) {
                'customer' => 'العميل',
                'broker' => 'الوسيط',
                default => '',
            }),
            ExportColumn::make('status')->label('الحالة')->formatStateUsing(fn (mixed $state): string => match (static::enumValue($state)) {
                RequestStatus::Active->value => 'نشط',
                RequestStatus::Paused->value => 'متوقف مؤقتًا',
                RequestStatus::Closed->value => 'مغلق',
                default => '',
            }),
            ExportColumn::make('stage')
                ->label('المرحلة العقارية')
                ->state(fn (Model $record): string => $record->includesPropertyRental()
                    ? (RequestFormSchema::stageOptions(Department::Rental)[static::enumValue($record->stage) ?? ''] ?? '')
                    : ''),
            ExportColumn::make('car_stage')
                ->label('مرحلة السيارة')
                ->state(fn (Model $record): mixed => $record->includesCarRental() ? $record->car_stage : null)
                ->formatStateUsing(fn (mixed $state): string => CarRentalRequestStage::tryFrom(static::enumValue($state) ?? '')?->label() ?? ''),
            ExportColumn::make('car_driver_option')
                ->label('خدمة السائق')
                ->state(fn (Model $record): mixed => $record->includesCarRental() ? $record->car_driver_option : null)
                ->formatStateUsing(fn (mixed $state): string => CarRentalDriverOption::tryFrom(static::enumValue($state) ?? '')?->label() ?? ''),
            ExportColumn::make('car_pickup_date')->label('تاريخ استلام السيارة')->state(fn (Model $record): string => $record->includesCarRental() ? ($record->car_pickup_date?->format('Y-m-d') ?? '') : ''),
            ExportColumn::make('car_return_date')->label('تاريخ إعادة السيارة')->state(fn (Model $record): string => $record->includesCarRental() ? ($record->car_return_date?->format('Y-m-d') ?? '') : ''),
            ExportColumn::make('car_type_preference')->label('نوع السيارة المفضل')->state(fn (Model $record): ?string => $record->includesCarRental() ? $record->car_type_preference : null)->formatStateUsing(fn (mixed $state): mixed => static::safeText($state)),
            ExportColumn::make('outcome')->label('النتيجة')->formatStateUsing(fn (mixed $state): string => match (static::enumValue($state)) {
                RequestOutcome::Successful->value => 'ناجح',
                RequestOutcome::Unsuccessful->value => 'غير ناجح',
                default => '',
            }),
            static::timestampColumn('next_follow_up_at', 'موعد المتابعة القادم'),
            ExportColumn::make('unit_type')->label('نوع الوحدة')->formatStateUsing(fn (mixed $state): string => match (static::enumValue($state)) {
                RequestUnitType::Apartment->value => 'شقة', RequestUnitType::Studio->value => 'استوديو', RequestUnitType::Villa->value => 'فيلا', RequestUnitType::Other->value => 'أخرى', default => '',
            }),
            ExportColumn::make('client_category')->label('نوع العميل')->formatStateUsing(fn (mixed $state): string => RequestClientCategory::tryFrom(static::enumValue($state) ?? '')?->label() ?? ''),
            static::textColumn('unit_type_other', 'تفصيل نوع الوحدة'),
            ExportColumn::make('bedrooms')->label('عدد الغرف'),
            ExportColumn::make('occupants')->label('عدد الأفراد'),
            ExportColumn::make('household')->label('قيمة الأسرة القديمة')->formatStateUsing(fn (mixed $state): string => match ($state) {
                true, 1, '1' => 'نعم', false, 0, '0' => 'لا', default => ''
            }),
            ExportColumn::make('rental_term')->label('مدة الإيجار')->formatStateUsing(fn (mixed $state): string => match (static::enumValue($state)) {
                'daily' => 'يومي', 'monthly' => 'شهري', 'half_yearly' => 'نصف سنوي', 'yearly' => 'سنوي', default => ''
            }),
            ExportColumn::make('rental_term_count')->label('عدد وحدات المدة'),
            ExportColumn::make('finishing')->label('نوع الفرش')->formatStateUsing(function (mixed $state): string {
                $value = static::enumValue($state);

                return RentalFurnishingType::tryFrom($value ?? '')?->label() ?? match ($value) {
                    FinishingLevel::Unfinished->value => 'قيمة قديمة — بدون تشطيب',
                    FinishingLevel::HalfFinished->value => 'قيمة قديمة — نصف تشطيب',
                    FinishingLevel::UltraSuperLux->value => 'قيمة قديمة — ألترا سوبر لوكس',
                    FinishingLevel::Smart->value => 'قيمة قديمة — ذكي',
                    default => '',
                };
            }),
            static::textColumn('finishing_other', 'تفصيل نوع الفرش'),
            ExportColumn::make('floor_preference')->label('تفضيل الدور')->formatStateUsing(fn (mixed $state): string => match (static::enumValue($state)) {
                FloorPreference::Ground->value => 'أرضي', FloorPreference::Low->value => 'منخفض', FloorPreference::Middle->value => 'متوسط', FloorPreference::High->value => 'مرتفع', FloorPreference::Top->value => 'أخير', FloorPreference::NoPreference->value => 'لا تفضيل', default => '',
            }),
            ExportColumn::make('elevator_required')->label('المصعد مطلوب')->formatStateUsing(fn (mixed $state): string => match ($state) {
                true, 1, '1' => 'نعم', false, 0, '0' => 'لا', default => ''
            }),
            ExportColumn::make('budget_declared')->label('ميزانية العميل'),
            ExportColumn::make('budget_targeted')->label('ميزانية السوق'),
            ExportColumn::make('budget_currency')->label('العملة'),
            ExportColumn::make('car_budget_declared')->label('ميزانية السيارة التي ذكرها العميل')->state(fn (Model $record): mixed => $record->includesCarRental() ? $record->car_budget_declared : null),
            ExportColumn::make('car_budget_targeted')->label('تقدير ميزانية السيارة')->state(fn (Model $record): mixed => $record->includesCarRental() ? $record->car_budget_targeted : null),
            ExportColumn::make('car_budget_currency')->label('عملة ميزانية السيارة')->state(fn (Model $record): ?string => $record->includesCarRental() ? $record->car_budget_currency : null),
            ExportColumn::make('car_budget_basis')->label('طريقة احتساب ميزانية السيارة')->state(fn (Model $record): mixed => $record->includesCarRental() ? $record->car_budget_basis : null)->formatStateUsing(fn (mixed $state): string => CarRentalBudgetBasis::tryFrom(static::enumValue($state) ?? '')?->label() ?? ''),
            static::textColumn('other_requirements', 'متطلبات أخرى'),
            static::textColumn('notes', 'ملاحظات'),
            static::textColumn('closeReason.name', 'تصنيف الإغلاق'),
            static::textColumn('outcome_notes', 'ملاحظات الإغلاق'),
            static::timestampColumn('closed_at', 'تاريخ الإغلاق'),
            static::timestampColumn('created_at', 'تاريخ إنشاء الطلب'),
        ];
    }

    protected static function dateTimeExportColumns(): array
    {
        return ['next_follow_up_at', 'closed_at', 'created_at'];
    }

    public static function modifyQuery(Builder $query): Builder
    {
        return $query->with(['customer.phoneNumbers', 'broker.phoneNumbers', 'closeReason']);
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return static::completedBody($export);
    }
}
