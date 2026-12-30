<?php

namespace App\Filament\Support;

use App\Enums\CarRentalBudgetBasis;
use App\Enums\CarRentalDriverOption;
use App\Enums\CarRentalRequestStage;
use App\Enums\ContactParty;
use App\Enums\Department;
use App\Enums\ElectricityMeterType;
use App\Enums\FinishingLevel;
use App\Enums\FloorPreference;
use App\Enums\LeadSourceType;
use App\Enums\RentalFurnishingType;
use App\Enums\RentalRequestServiceType;
use App\Enums\RentalTerm;
use App\Enums\RequestClientCategory;
use App\Enums\RequestStatus;
use App\Enums\RequestUnitType;
use App\Models\Area;
use App\Models\RentalArea;
use App\Models\RentalBroker;
use App\Models\RentalCustomer;
use App\Models\RentalLeadSource;
use App\Models\RentalRequest;
use App\Models\ResaleArea;
use App\Models\ResaleBroker;
use App\Models\ResaleCustomer;
use App\Models\ResaleLeadSource;
use App\Models\User;
use App\Services\AreaService;
use App\Services\BrokerService;
use App\Services\CustomerService;
use App\Support\DateTimePresenter;
use App\Support\RecordCode;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

final class RequestFormSchema
{
    public static function configure(Schema $schema, Department $department, bool $editing = false): Schema
    {
        [$customerClass, $brokerClass, $areaClass, $sourceClass] = match ($department) {
            Department::Rental => [RentalCustomer::class, RentalBroker::class, RentalArea::class, RentalLeadSource::class],
            Department::Resale => [ResaleCustomer::class, ResaleBroker::class, ResaleArea::class, ResaleLeadSource::class],
        };

        $areaOptions = fn (Get $get): array => Area::query()
            ->when(
                $editing && filled($get('area_id')),
                fn ($query) => $query->withTrashed()->where(function ($query) use ($get): void {
                    $query->whereNull('deleted_at')->orWhere($query->getModel()->getKeyName(), $get('area_id'));
                }),
                fn ($query) => $query->whereNull('deleted_at')
            )
            ->orderBy('governorate')
            ->orderBy('name')
            ->get(['id', 'governorate', 'name'])
            ->mapWithKeys(fn ($area): array => [$area->id => "{$area->governorate} — {$area->name}"])
            ->all();

        $contactOptions = fn (Get $get): array => array_filter([
            ContactParty::Customer->value => filled($get('customer_id')) ? 'العميل' : null,
            ContactParty::Broker->value => filled($get('broker_id')) ? 'الوسيط' : null,
        ]);

        $components = [
            Section::make($department === Department::Rental ? 'بيانات الطلب الأساسية' : 'أطراف الطلب')
                ->icon($department === Department::Rental ? 'heroicon-o-squares-plus' : 'heroicon-o-user-group')
                ->schema([
                    ...($department === Department::Rental ? [
                        Select::make('service_type')
                            ->label('نوع الخدمة')
                            ->options(function (?Model $record) use ($editing): array {
                                $options = RentalRequestServiceType::options();
                                if (! $editing || ! $record instanceof RentalRequest) {
                                    return $options;
                                }

                                $current = $record->service_type ?? RentalRequestServiceType::Property;

                                return [$current->value => $current->label()];
                            })
                            ->default(RentalRequestServiceType::Property->value)
                            ->required()
                            ->disabled($editing)
                            ->live()
                            ->helperText($editing
                                ? 'نوع الخدمة ثابت بعد تسجيل الطلب. لإنشاء الخدمة الأخرى، افتح طلبًا منفصلًا للعميل نفسه.'
                                : 'اختر خدمة واحدة للطلب. يمكنك تسجيل الخدمة الأخرى بطلب منفصل للعميل نفسه.'),
                    ] : []),
                    Select::make('customer_id')
                        ->label('العميل')
                        ->options(fn (Get $get): array => $customerClass::query()
                            ->when(
                                $editing && filled($get('customer_id')),
                                fn ($query) => $query->withTrashed()->where(function ($query) use ($get): void {
                                    $query->whereNull('deleted_at')->orWhere($query->getModel()->getKeyName(), $get('customer_id'));
                                }),
                            )
                            ->orderBy('name')->pluck('name', 'id')->all())
                        ->searchable()
                        ->placeholder('اختر عميلًا إن كان معروفًا')
                        ->createOptionForm([
                            TextInput::make('name')
                                ->label('الاسم')
                                ->required()
                                ->maxLength(255)
                                ->live(debounce: 500)
                                ->afterStateUpdated(function (Set $set): void {
                                    $set('reviewed_similar_names', false);
                                }),
                            ContactPhonesField::make(required: true),
                            TextInput::make('nationality')->label('الجنسية')->maxLength(100),
                            ...LeadSourceFormFields::make($sourceClass),
                            Checkbox::make('reviewed_similar_names')
                                ->label('تأكيد: هذا عميل مختلف رغم تشابه الاسم.')
                                ->visible(fn (Get $get): bool => app(CustomerService::class)->hasSimilarNames(
                                    $department,
                                    (string) $get('name'),
                                )),
                        ])
                        ->createOptionUsing(function (array $data, Schema $schema) use ($department): int {
                            $actor = auth()->user();
                            abort_unless($actor instanceof User, 403);
                            $reviewedSimilarNames = (bool) ($data['reviewed_similar_names'] ?? false);
                            unset($data['reviewed_similar_names']);
                            $data = ContactPhonesField::toServiceData($data);

                            return FilamentValidationHandler::run(
                                fn (): int => (int) app(CustomerService::class)->create($actor, $department, $data, $reviewedSimilarNames)->getKey(),
                                $schema,
                                'تعذر إضافة العميل'
                            );
                        })
                        ->live(),
                    Select::make('broker_id')
                        ->label('الوسيط')
                        ->options(fn (): array => $brokerClass::query()
                            ->with('phoneNumbers')
                            ->orderBy('name')
                            ->get(['id', 'name'])
                            ->mapWithKeys(function ($broker): array {
                                $primaryPhone = $broker->primaryPhone()?->phone_e164;
                                $additionalCount = $broker->phoneNumbers->where('is_primary', false)->count();
                                $label = filled($primaryPhone) ? "{$broker->name} — {$primaryPhone}" : $broker->name;

                                if ($additionalCount > 0) {
                                    $label .= " (+{$additionalCount} أرقام إضافية)";
                                }

                                return [$broker->id => $label];
                            })
                            ->all())
                        ->searchable()
                        ->placeholder('اختر وسيطًا إن وجد')
                        ->createOptionForm(BrokerFormSchema::fields($department))
                        ->createOptionModalHeading('إضافة وسيط')
                        ->createOptionAction(fn (Action $action) => $action->modalSubmitActionLabel('إضافة الوسيط'))
                        ->createOptionUsing(function (array $data, Schema $schema) use ($department): int {
                            $actor = auth()->user();
                            abort_unless($actor instanceof User, 403);
                            $reviewedSimilarNames = (bool) ($data['reviewed_similar_names'] ?? false);
                            unset($data['reviewed_similar_names']);
                            $data = ContactPhonesField::toServiceData($data);

                            return FilamentValidationHandler::run(
                                fn (): int => (int) app(BrokerService::class)->create($actor, $department, $data, $reviewedSimilarNames)->getKey(),
                                $schema,
                                'تعذر إضافة الوسيط'
                            );
                        })
                        ->live(),
                    TextInput::make('client_nationality')
                        ->label('جنسية العميل (اختياري لطلبات الوسيط فقط)')
                        ->maxLength(100)
                        ->visible(fn (Get $get): bool => filled($get('broker_id')) && blank($get('customer_id'))),
                    Placeholder::make('broker_dealing_method_preview')
                        ->label('بيانات التعامل مع الوسيط')
                        ->content(function (Get $get) use ($brokerClass): string {
                            $broker = filled($get('broker_id')) ? $brokerClass::query()->find($get('broker_id')) : null;
                            if (! $broker) {
                                return '—';
                            }

                            $parts = array_filter([
                                filled($broker->nationality) ? "الجنسية: {$broker->nationality}" : null,
                                filled($broker->dealing_method) ? "طريقة التعامل: {$broker->dealing_method}" : null,
                            ]);

                            return $parts !== [] ? implode(' | ', $parts) : 'لم تُسجل طريقة تعامل أو جنسية لهذا الوسيط بعد.';
                        })
                        ->visible(fn (Get $get): bool => filled($get('broker_id')))
                        ->columnSpanFull(),
                    Select::make('contact_party')
                        ->label('جهة الاتصال')
                        ->options($contactOptions)
                        ->required(fn (Get $get): bool => filled($get('customer_id')) && filled($get('broker_id')))
                        ->dehydrated(fn (Get $get): bool => filled($get('customer_id')) && filled($get('broker_id')))
                        ->visible(fn (Get $get): bool => filled($get('customer_id')) && filled($get('broker_id'))),
                    Select::make('area_id')
                        ->label('المنطقة والمحافظة')
                        ->options($areaOptions)
                        ->searchable()
                        ->required(fn (Get $get): bool => $department !== Department::Rental || self::selectedServiceType($get('service_type'))->includesProperty())
                        ->visible(fn (Get $get): bool => $department !== Department::Rental || self::selectedServiceType($get('service_type'))->includesProperty())
                        ->createOptionForm([
                            Select::make('governorate')
                                ->label('المحافظة')
                                ->options(['القاهرة' => 'القاهرة', 'الجيزة' => 'الجيزة'])
                                ->required(),
                            TextInput::make('name')
                                ->label('اسم المنطقة')
                                ->required()
                                ->maxLength(100),
                        ])
                        ->createOptionUsing(function (array $data, Schema $schema): int {
                            $actor = auth()->user();
                            abort_unless($actor instanceof User, 403);

                            return FilamentValidationHandler::run(
                                fn (): int => (int) app(AreaService::class)->create($actor, $data)->getKey(),
                                $schema,
                                'تعذر إضافة المنطقة'
                            );
                        })
                        ->createOptionAction(fn ($action) => $action->visible(
                            fn (): bool => auth()->user()?->is_company_manager || (bool) auth()->user()?->canAddRentalAreas()
                        )),
                    ...LeadSourceFormFields::make($sourceClass, $editing),
                    ...(! $editing ? [Select::make('owner_user_id')
                        ->label('الموظف المسؤول')
                        ->options(function () use ($department): array {
                            $actor = auth()->user();
                            $query = User::query();

                            if ($actor instanceof User && $actor->canManageDepartment($department)) {
                                $query->where(function ($query) use ($actor, $department): void {
                                    $query->whereKey($actor->id)->orWhereHas(
                                        'departmentMemberships',
                                        fn ($membershipQuery) => $membershipQuery->where('department', $department->value),
                                    );
                                });
                            } elseif ($actor instanceof User) {
                                $query->whereKey($actor->id);
                            } else {
                                $query->whereRaw('1 = 0');
                            }

                            return $query->orderBy('name')->pluck('name', 'id')->all();
                        })
                        ->default(fn (): ?int => auth()->id())
                        ->searchable()
                        ->required()] : []),
                    ...(! $editing ? [DateTimePicker::make('next_follow_up_at')
                        ->label('موعد المتابعة القادمة')
                        ->native(false)
                        ->seconds(false)
                        ->minDate(today())
                        ->rule('after:now')
                        ->validationMessages(['after' => 'يجب أن يكون الموعد بعد الوقت الحالي.'])
                        ->required()] : []),
                ])
                ->columns($department === Department::Rental
                    ? ['default' => 1, 'md' => 2, 'xl' => 3]
                    : 2)
                ->columnSpan($department === Department::Rental ? 'full' : 1),
        ];

        if ($department === Department::Rental) {
            $components[] = Section::make('متطلبات الإيجار')
                ->icon('heroicon-o-home-modern')
                ->schema([
                    Select::make('client_category')->label('نوع العميل')->options(RequestClientCategory::options()),
                    Select::make('unit_type')->label('نوع الوحدة')->options(self::unitTypeOptions())->live(),
                    TextInput::make('unit_type_other')->label('توضيح نوع الوحدة')->maxLength(255)
                        ->visible(fn (Get $get): bool => $get('unit_type') === RequestUnitType::Other->value)
                        ->required(fn (Get $get): bool => $get('unit_type') === RequestUnitType::Other->value),
                    TextInput::make('bedrooms')->label('غرف النوم')->numeric()->integer()->minValue(1)->maxValue(100),
                    TextInput::make('occupants')->label('الأفراد')->numeric()->integer()->minValue(1)->maxValue(1000),
                    Select::make('rental_term')
                        ->label('مدة الإيجار')
                        ->options(self::rentalTermOptions())
                        ->helperText('في الإيجار نصف السنوي والسنوي يكون السداد شهريًا.')
                        ->live(),
                    TextInput::make('rental_term_count')->label('مدة العقد (بالأرقام)')->numeric()->integer()->minValue(1)->maxValue(3650),
                    Select::make('finishing')
                        ->label('نوع الفرش')
                        ->options(fn (Get $get): array => self::finishingOptions($editing, $get('finishing')))
                        ->live(),
                    TextInput::make('finishing_other')->label('توضيح نوع الفرش')->maxLength(255)
                        ->visible(fn (Get $get): bool => $get('finishing') === RentalFurnishingType::Other->value)
                        ->required(fn (Get $get): bool => $get('finishing') === RentalFurnishingType::Other->value),
                    Select::make('floor_preference')->label('الدور المفضل')->options(self::floorPreferenceOptions()),
                    Toggle::make('elevator_required')->label('يشترط مصعد'),
                ])
                ->columns(['default' => 1, 'md' => 2, 'xl' => 3])
                ->columnSpanFull()
                ->visible(fn (Get $get): bool => self::selectedServiceType($get('service_type'))->includesProperty());

            $components[] = Section::make('متطلبات السيارة')
                ->icon('heroicon-o-truck')
                ->description('تواريخ الاستلام والإعادة تقديرية للطلب، ولا تنشئ حجزًا للسيارة.')
                ->schema([
                    Select::make('car_driver_option')
                        ->label('خدمة السائق')
                        ->options(CarRentalDriverOption::options())
                        ->required(fn (Get $get): bool => self::selectedServiceType($get('service_type'))->includesCar()),
                    DatePicker::make('car_pickup_date')
                        ->label('تاريخ استلام السيارة')
                        ->native(false),
                    DatePicker::make('car_return_date')
                        ->label('تاريخ إعادة السيارة')
                        ->native(false)
                        ->helperText('يمكن إدخال تاريخ الإعادة وحده؛ عند إدخال التاريخين يجب ألا يسبق الإعادة الاستلام.'),
                    TextInput::make('car_type_preference')
                        ->label('نوع السيارة المفضل')
                        ->maxLength(255)
                        ->placeholder('مثال: عائلية أو اقتصادية'),
                    TextInput::make('car_budget_declared')
                        ->label('ميزانية السيارة التي ذكرها العميل')
                        ->numeric()
                        ->minValue(0.01),
                    TextInput::make('car_budget_targeted')
                        ->label('تقدير ميزانية السيارة')
                        ->numeric()
                        ->minValue(0.01),
                    Select::make('car_budget_currency')
                        ->label('عملة ميزانية السيارة')
                        ->options(['EGP' => 'جنيه مصري', 'USD' => 'دولار أمريكي'])
                        ->default('EGP'),
                    Select::make('car_budget_basis')
                        ->label('طريقة احتساب الميزانية')
                        ->options(CarRentalBudgetBasis::options())
                        ->required(fn (Get $get): bool => filled($get('car_budget_declared')) || filled($get('car_budget_targeted'))),
                ])
                ->columns(['default' => 1, 'md' => 2, 'xl' => 4])
                ->columnSpanFull()
                ->visible(fn (Get $get): bool => self::selectedServiceType($get('service_type'))->includesCar());
        } else {
            $components[] = Section::make('متطلبات الشراء')
                ->icon('heroicon-o-home-modern')
                ->schema([
                    Select::make('client_category')->label('نوع العميل')->options(RequestClientCategory::options()),
                    Select::make('unit_type')->label('نوع الوحدة')->options(self::unitTypeOptions())->live(),
                    TextInput::make('unit_type_other')->label('توضيح نوع الوحدة')->maxLength(255)
                        ->visible(fn (Get $get): bool => $get('unit_type') === RequestUnitType::Other->value)
                        ->required(fn (Get $get): bool => $get('unit_type') === RequestUnitType::Other->value),
                    TextInput::make('area_min')->label('المساحة من (م²)')->numeric()->minValue(0.01),
                    TextInput::make('area_max')->label('المساحة إلى (م²)')->numeric()->minValue(0.01),
                    TextInput::make('occupants')->label('عدد الأفراد')->numeric()->integer()->minValue(1)->maxValue(1000),
                    TextInput::make('bedrooms')->label('عدد الغرف')->numeric()->integer()->minValue(1)->maxValue(100),
                    TextInput::make('bathrooms')->label('عدد الحمامات')->numeric()->integer()->minValue(1)->maxValue(100),
                    TextInput::make('building_year')->label('سنة البناء')->numeric()->integer()->minValue(1800)->maxValue((int) now()->format('Y')),
                    Select::make('elevator_required')->label('المصعد')->options(self::booleanPreferenceOptions('مطلوب', 'غير مطلوب'))->placeholder('غير محدد'),
                    Select::make('water_meter')->label('عداد المياه')->options(self::booleanPreferenceOptions('يوجد', 'لا يوجد'))->placeholder('غير محدد'),
                    Select::make('electricity_meter_type')->label('عداد الكهرباء')->options(ElectricityMeterType::options())->placeholder('غير محدد'),
                    Select::make('gas_available')->label('عداد الغاز')->options(self::booleanPreferenceOptions('يوجد', 'لا يوجد'))->placeholder('غير محدد'),
                ])
                ->columns(2);
        }

        $components[] = Section::make('الميزانية والملاحظات')
            ->icon('heroicon-o-banknotes')
            ->columnSpanFull()
            ->schema([
                TextInput::make('budget_declared')->label('ميزانية العميل')->numeric()->minValue(0.01),
                TextInput::make('budget_targeted')->label('ميزانية السوق')->numeric()->minValue(0.01),
                Select::make('budget_currency')
                    ->label('العملة')
                    ->options(['EGP' => 'جنيه مصري', 'USD' => 'دولار أمريكي'])
                    ->default('EGP'),
                Textarea::make('other_requirements')->label('متطلبات أخرى')->rows(3)->columnSpanFull(),
                Textarea::make('notes')->label('ملاحظات داخلية')->rows(3)->columnSpanFull(),
            ])
            ->columns(3);

        return $schema
            ->columns($department === Department::Rental ? 1 : 2)
            ->components($components);
    }

    public static function details(Schema $schema, Department $department): Schema
    {
        $stageOptions = self::stageOptions($department);

        $mainComponents = [
            Section::make('بيانات التواصل')
                ->icon('heroicon-o-user-group')
                ->schema([
                    TextEntry::make('customer.name')
                        ->label('العميل')
                        ->icon('heroicon-m-user')
                        ->weight(FontWeight::Bold)
                        ->placeholder('غير مربوط')
                        ->formatStateUsing(function ($state, ?Model $record) use ($department): string {
                            if (blank($state)) {
                                return 'غير معروف';
                            }
                            $code = RecordCode::customer($department, $record?->customer_id);

                            return $code ? "{$state} ({$code})" : (string) $state;
                        }),
                    TextEntry::make('customer_primary_phone')
                        ->label('هاتف العميل')
                        ->icon('heroicon-m-phone')
                        ->state(fn (?Model $record): ?string => $record?->customer?->primaryPhone()?->phone_e164)
                        ->placeholder('—')
                        ->copyable()
                        ->copyMessage('تم نسخ رقم الهاتف')
                        ->url(fn (?Model $record): ?string => ($phone = $record?->customer?->primaryPhone()?->phone_e164) ? "tel:{$phone}" : null)
                        ->extraAttributes(['class' => 'font-mono text-primary-600 dark:text-primary-400']),
                    TextEntry::make('customer_whatsapp')
                        ->label('واتساب العميل')
                        ->icon('heroicon-m-chat-bubble-left-ellipsis')
                        ->state(fn (?Model $record): ?string => $record?->customer?->primaryPhone()?->phone_e164 ? 'واتساب' : null)
                        ->placeholder('—')
                        ->url(function (?Model $record): ?string {
                            $phone = $record?->customer?->primaryPhone()?->phone_e164;
                            if (blank($phone)) {
                                return null;
                            }
                            $digits = preg_replace('/\D+/', '', $phone);

                            return "https://wa.me/{$digits}";
                        })
                        ->openUrlInNewTab()
                        ->badge()
                        ->color('success')
                        ->visible(fn (?Model $record): bool => filled($record?->customer?->primaryPhone()?->phone_e164)),
                    TextEntry::make('contact_party')
                        ->label('جهة الاتصال')
                        ->badge()
                        ->color(fn ($state): string => match (self::enumValue($state)) {
                            'customer' => 'primary',
                            'broker' => 'warning',
                            default => 'gray',
                        })
                        ->formatStateUsing(fn ($state): string => match (self::enumValue($state)) {
                            'customer' => 'العميل',
                            'broker' => 'الوسيط',
                            default => '—',
                        }),
                    TextEntry::make('broker.name')
                        ->label('الوسيط العقاري')
                        ->icon('heroicon-m-briefcase')
                        ->state(fn (?Model $record): ?string => $record?->broker?->name ?? $record?->broker_name_snapshot)
                        ->placeholder('لا يوجد وسيط'),
                    TextEntry::make('broker_primary_phone')
                        ->label('هاتف الوسيط')
                        ->icon('heroicon-m-phone')
                        ->state(fn (?Model $record): ?string => self::brokerPrimaryPhone($record))
                        ->placeholder('—')
                        ->copyable()
                        ->copyMessage('تم نسخ رقم هاتف الوسيط')
                        ->url(fn (?Model $record): ?string => ($phone = self::brokerPrimaryPhone($record)) ? "tel:{$phone}" : null)
                        ->extraAttributes(['class' => 'font-mono text-primary-600 dark:text-primary-400', 'dir' => 'ltr'])
                        ->visible(fn (?Model $record): bool => filled($record?->broker_id) || filled($record?->broker_name_snapshot)),
                    TextEntry::make('broker.nationality')
                        ->label('جنسية الوسيط')
                        ->placeholder('—')
                        ->visible(fn (?Model $record): bool => filled($record?->broker?->nationality)),
                    TextEntry::make('broker.dealing_method')
                        ->label('طريقة التعامل مع الوسيط')
                        ->placeholder('—')
                        ->columnSpanFull()
                        ->visible(fn (?Model $record): bool => filled($record?->broker?->dealing_method)),
                    TextEntry::make('area_location')
                        ->label('المنطقة والمحافظة')
                        ->icon('heroicon-m-map-pin')
                        ->state(fn (?Model $record): string => $record?->area ? "{$record->area->governorate} — {$record->area->name}" : '—')
                        ->placeholder('—')
                        ->visible(fn (?Model $record): bool => $department !== Department::Rental || $record?->includesPropertyRental()),
                    TextEntry::make('leadSource.name')
                        ->label('مصدر وصول الطلب')
                        ->icon('heroicon-m-arrow-trending-up')
                        ->placeholder('—'),
                    TextEntry::make('lead_source_other')
                        ->label(fn (?Model $record): string => $record?->leadSource?->type === LeadSourceType::Other
                            ? 'توضيح مصدر وصول الطلب'
                            : 'المنصة أو تفاصيل مصدر وصول الطلب')
                        ->placeholder('—')
                        ->visible(fn (?Model $record): bool => filled($record?->lead_source_other)),
                    TextEntry::make('lead_source_referrer_display')
                        ->label('الشخص المُحيل (الطلب)')
                        ->state(fn (?Model $record): string => match (true) {
                            filled($record?->lead_source_referrer_name) => (string) $record->lead_source_referrer_name,
                            $record?->lead_source_referrer_unknown === true => 'الاسم غير معروف',
                            default => 'لم يُسجل',
                        })
                        ->visible(fn (?Model $record): bool => $record?->leadSource?->type === LeadSourceType::PersonReferral),
                    TextEntry::make('customer.leadSource.name')
                        ->label('مصدر وصول العميل')
                        ->icon('heroicon-m-user-plus')
                        ->placeholder('—')
                        ->visible(fn (?Model $record): bool => filled($record?->customer?->lead_source_id)),
                    TextEntry::make('customer.lead_source_other')
                        ->label(fn (?Model $record): string => $record?->customer?->leadSource?->type === LeadSourceType::Other
                            ? 'توضيح مصدر وصول العميل'
                            : 'تفاصيل مصدر وصول العميل')
                        ->placeholder('—')
                        ->visible(fn (?Model $record): bool => filled($record?->customer?->lead_source_other)),
                    TextEntry::make('customer_lead_source_referrer_display')
                        ->label('الشخص المُحيل (العميل)')
                        ->state(fn (?Model $record): string => match (true) {
                            filled($record?->customer?->lead_source_referrer_name) => (string) $record->customer->lead_source_referrer_name,
                            $record?->customer?->lead_source_referrer_unknown === true => 'الاسم غير معروف',
                            default => 'لم يُسجل',
                        })
                        ->visible(fn (?Model $record): bool => $record?->customer?->leadSource?->type === LeadSourceType::PersonReferral),
                ])
                ->columns(['default' => 1, 'sm' => 2]),
        ];

        if ($department === Department::Rental) {
            $mainComponents[] = Section::make('الخدمة المطلوبة')
                ->icon('heroicon-o-squares-plus')
                ->schema([
                    TextEntry::make('service_type')
                        ->label('نوع الخدمة')
                        ->badge()
                        ->color('info')
                        ->formatStateUsing(fn ($state): string => RentalRequestServiceType::tryFrom(self::enumValue($state) ?? '')?->label() ?? RentalRequestServiceType::Property->label()),
                ])
                ->columns(1);
        }

        if ($department === Department::Rental) {
            $mainComponents[] = Section::make('مواصفات الوحدة')
                ->icon('heroicon-o-home-modern')
                ->schema([
                    TextEntry::make('unit_type')
                        ->label('نوع الوحدة')
                        ->badge()
                        ->color('gray')
                        ->formatStateUsing(fn ($state): string => self::unitTypeOptions()[self::enumValue($state) ?? ''] ?? '—'),
                    TextEntry::make('unit_type_other')
                        ->label('توضيح نوع الوحدة')
                        ->placeholder('—')
                        ->visible(fn (?Model $record): bool => filled($record?->unit_type_other)),
                    TextEntry::make('client_category')
                        ->label('نوع العميل')
                        ->badge()
                        ->formatStateUsing(fn ($state): string => RequestClientCategory::options()[self::enumValue($state) ?? ''] ?? '—'),
                    TextEntry::make('rental_term_summary')
                        ->label('مدة الإيجار')
                        ->icon('heroicon-m-calendar-days')
                        ->state(function (?Model $record): string {
                            if (! $record || blank($record->rental_term)) {
                                return '—';
                            }
                            $term = self::rentalTermOptions()[self::enumValue($record->rental_term) ?? ''] ?? '—';
                            $count = $record->rental_term_count;

                            return $count ? "{$term} ({$count})" : $term;
                        }),
                    TextEntry::make('finishing')
                        ->label('نوع الفرش')
                        ->badge()
                        ->color('gray')
                        ->formatStateUsing(fn ($state): string => self::finishingOptions(true, $state)[self::enumValue($state) ?? ''] ?? '—'),
                    TextEntry::make('finishing_other')
                        ->label('توضيح نوع الفرش')
                        ->placeholder('—')
                        ->visible(fn (?Model $record): bool => filled($record?->finishing_other)),
                    TextEntry::make('bedrooms')
                        ->label('غرف النوم')
                        ->icon('heroicon-m-building-office')
                        ->placeholder('—'),
                    TextEntry::make('occupants')
                        ->label('الأفراد')
                        ->icon('heroicon-m-user-group')
                        ->placeholder('—'),
                    TextEntry::make('floor_preference')
                        ->label('الدور المفضل')
                        ->formatStateUsing(fn ($state): string => self::floorPreferenceOptions()[self::enumValue($state) ?? ''] ?? '—'),
                    TextEntry::make('elevator_required')
                        ->label('المصعد')
                        ->badge()
                        ->color(fn ($state): string => $state === null ? 'gray' : ($state ? 'success' : 'gray'))
                        ->formatStateUsing(fn ($state): string => $state === null ? '—' : ($state ? 'يشترط مصعد' : 'لا يشترط')),
                ])
                ->columns(['default' => 1, 'sm' => 2, 'md' => 3])
                ->visible(fn (?Model $record): bool => $record?->includesPropertyRental() ?? true);
        } else {
            $mainComponents[] = Section::make('مواصفات الوحدة')
                ->icon('heroicon-o-home-modern')
                ->schema([
                    TextEntry::make('unit_type')
                        ->label('نوع الوحدة')
                        ->badge()
                        ->color('gray')
                        ->formatStateUsing(fn ($state): string => self::unitTypeOptions()[self::enumValue($state) ?? ''] ?? '—'),
                    TextEntry::make('unit_type_other')
                        ->label('توضيح نوع الوحدة')
                        ->placeholder('—')
                        ->visible(fn (?Model $record): bool => filled($record?->unit_type_other)),
                    TextEntry::make('area_range')
                        ->label('نطاق المساحة المطلوبة')
                        ->icon('heroicon-m-arrows-pointing-out')
                        ->state(function (?Model $record): string {
                            if (! $record) {
                                return '—';
                            }
                            $min = $record->area_min ? number_format((float) $record->area_min, 1) : null;
                            $max = $record->area_max ? number_format((float) $record->area_max, 1) : null;
                            if ($min && $max) {
                                return "من {$min} م² إلى {$max} م²";
                            }
                            if ($min) {
                                return "من {$min} م² فما فوق";
                            }
                            if ($max) {
                                return "حتى {$max} م²";
                            }

                            return '—';
                        }),
                    TextEntry::make('area_min')
                        ->label('المساحة من (م²)')
                        ->numeric(decimalPlaces: 2)
                        ->placeholder('—'),
                    TextEntry::make('area_max')
                        ->label('المساحة إلى (م²)')
                        ->numeric(decimalPlaces: 2)
                        ->placeholder('—'),
                    TextEntry::make('client_category')
                        ->label('نوع العميل')
                        ->badge()
                        ->formatStateUsing(fn ($state): string => RequestClientCategory::options()[self::enumValue($state) ?? ''] ?? '—'),
                    TextEntry::make('occupants')->label('عدد الأفراد')->placeholder('—'),
                    TextEntry::make('bedrooms')->label('عدد الغرف')->placeholder('—'),
                    TextEntry::make('bathrooms')->label('عدد الحمامات')->placeholder('—'),
                    TextEntry::make('building_year')->label('سنة البناء')->placeholder('—'),
                    TextEntry::make('elevator_required')
                        ->label('المصعد')
                        ->formatStateUsing(fn ($state): string => $state === null ? 'غير محدد' : ($state ? 'مطلوب' : 'غير مطلوب')),
                    TextEntry::make('water_meter')
                        ->label('عداد المياه')
                        ->formatStateUsing(fn ($state): string => $state === null ? 'غير محدد' : ($state ? 'يوجد' : 'لا يوجد')),
                    TextEntry::make('electricity_meter_type')
                        ->label('عداد الكهرباء')
                        ->formatStateUsing(fn ($state): string => ElectricityMeterType::tryFrom(self::enumValue($state) ?? '')?->label() ?? 'غير محدد'),
                    TextEntry::make('gas_available')
                        ->label('عداد الغاز')
                        ->formatStateUsing(fn ($state): string => $state === null ? 'غير محدد' : ($state ? 'يوجد' : 'لا يوجد')),
                ])
                ->columns(['default' => 1, 'sm' => 2, 'md' => 3]);
        }

        if ($department === Department::Rental) {
            $mainComponents[] = Section::make('تأجير السيارة')
                ->icon('heroicon-o-truck')
                ->schema([
                    TextEntry::make('car_driver_option')
                        ->label('خدمة السائق')
                        ->badge()
                        ->color('gray')
                        ->formatStateUsing(fn ($state): string => CarRentalDriverOption::tryFrom(self::enumValue($state) ?? '')?->label() ?? '—'),
                    TextEntry::make('car_pickup_date')->label('تاريخ الاستلام')->date('d/m/Y')->placeholder('—'),
                    TextEntry::make('car_return_date')->label('تاريخ الإعادة')->date('d/m/Y')->placeholder('—'),
                    TextEntry::make('car_type_preference')->label('نوع السيارة المفضل')->placeholder('—'),
                    TextEntry::make('car_budget_declared')
                        ->label('ميزانية السيارة التي ذكرها العميل')
                        ->formatStateUsing(fn ($state, ?Model $record): string => self::formatBudget($state, $record?->car_budget_currency)),
                    TextEntry::make('car_budget_targeted')
                        ->label('تقدير ميزانية السيارة')
                        ->formatStateUsing(fn ($state, ?Model $record): string => self::formatBudget($state, $record?->car_budget_currency)),
                    TextEntry::make('car_budget_basis')
                        ->label('طريقة احتساب الميزانية')
                        ->formatStateUsing(fn ($state): string => CarRentalBudgetBasis::tryFrom(self::enumValue($state) ?? '')?->label() ?? '—'),
                ])
                ->columns(['default' => 1, 'sm' => 2, 'md' => 3])
                ->visible(fn (?Model $record): bool => $record?->includesCarRental() ?? false);
        }

        $mainComponents[] = Section::make('الميزانية')
            ->icon('heroicon-o-banknotes')
            ->schema([
                TextEntry::make('budget_declared')
                    ->label('ميزانية العميل')
                    ->weight(FontWeight::Bold)
                    ->size(TextSize::Large)
                    ->color('primary')
                    ->formatStateUsing(function ($state, ?Model $record): string {
                        if ($state === null || $state === '') {
                            return '—';
                        }
                        $curr = $record?->budget_currency === 'USD' ? 'USD' : 'ج.م';

                        return number_format((float) $state, 2)." {$curr}";
                    })
                    ->placeholder('—'),
                TextEntry::make('budget_targeted')
                    ->label('ميزانية السوق')
                    ->weight(FontWeight::SemiBold)
                    ->size(TextSize::Medium)
                    ->formatStateUsing(function ($state, ?Model $record): string {
                        if ($state === null || $state === '') {
                            return '—';
                        }
                        $curr = $record?->budget_currency === 'USD' ? 'USD' : 'ج.م';

                        return number_format((float) $state, 2)." {$curr}";
                    })
                    ->placeholder('—'),
                TextEntry::make('budget_currency')
                    ->label('العملة المعتمدة')
                    ->badge()
                    ->color(fn ($state): string => $state === 'USD' ? 'success' : 'info')
                    ->formatStateUsing(fn ($state): string => match ($state) {
                        'USD' => 'دولار أمريكي (USD)',
                        'EGP' => 'جنيه مصري (EGP)',
                        default => '—',
                    }),
            ])
            ->columns(['default' => 1, 'sm' => 3])
            ->visible(fn (?Model $record): bool => $department !== Department::Rental || ($record?->includesPropertyRental() ?? true));

        $mainComponents[] = Section::make('ملاحظات إضافية')
            ->icon('heroicon-o-document-text')
            ->collapsible()
            ->schema([
                TextEntry::make('other_requirements')
                    ->label('متطلبات أخرى')
                    ->placeholder('لا توجد متطلبات أخرى مسجلة')
                    ->columnSpanFull(),
                TextEntry::make('notes')
                    ->label('ملاحظات داخلية')
                    ->placeholder('لا توجد ملاحظات داخلية')
                    ->columnSpanFull(),
            ]);

        $mainComponents[] = Section::make('تفاصيل الإغلاق')
            ->icon('heroicon-o-lock-closed')
            ->schema([
                TextEntry::make('outcome')
                    ->label('النتيجة')
                    ->badge()
                    ->color(fn ($state): string => match (self::enumValue($state)) {
                        'successful' => 'success',
                        'unsuccessful' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state): string => match (self::enumValue($state)) {
                        'successful' => 'ناجح',
                        'unsuccessful' => 'غير ناجح',
                        default => '—',
                    }),
                TextEntry::make('closeReason.name')
                    ->label('تصنيف الإغلاق')
                    ->placeholder('—'),
                TextEntry::make('outcome_reason_text')
                    ->label('سبب الإغلاق (سجل قديم)')
                    ->placeholder('—')
                    ->columnSpanFull(),
                TextEntry::make('closed_at')
                    ->label('تاريخ ووقت الإغلاق')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—'),
                TextEntry::make('outcome_notes')
                    ->label('ملاحظات الإغلاق')
                    ->placeholder('—')
                    ->columnSpanFull(),
            ])
            ->columns(['default' => 1, 'sm' => 2])
            ->visible(fn (?Model $record): bool => filled($record?->outcome));

        $mainComponents[] = Section::make($department === Department::Rental ? 'بيانات الصفقة والتجديدات' : 'بيانات الصفقة')
            ->icon('heroicon-o-banknotes')
            ->schema([
                TextEntry::make('deal.deal_date')
                    ->label('تاريخ الصفقة')
                    ->date('d/m/Y')
                    ->placeholder('—'),
                TextEntry::make('deal_total_display')
                    ->label('القيمة الإجمالية')
                    ->state(fn (?Model $record): string => $record?->deal
                        ? number_format((float) $record->deal->agreed_total_value, 2).' '.$record->deal->currency
                        : '—'),
                TextEntry::make('deal_unit_display')
                    ->label('الوحدة')
                    ->state(fn (?Model $record): string => $record?->deal
                        ? (implode(' — ', array_filter([
                            $record->deal->unit_type,
                            $record->deal->unit_area ? $record->deal->unit_area.' م²' : null,
                            $record->deal->unit_location,
                            $record->deal->unit_code ? 'كود '.$record->deal->unit_code : null,
                        ])) ?: '—')
                        : '—')
                    ->columnSpanFull(),
                TextEntry::make('deal_contact_display')
                    ->label('ممثل التواصل / المندوب')
                    ->state(fn (?Model $record): string => $record?->deal
                        ? (implode(' / ', array_filter([
                            $record->deal->contact_representative,
                            $record->deal->field_agent_name,
                        ])) ?: '—')
                        : '—'),
                TextEntry::make('deal_context_display')
                    ->label($department === Department::Rental ? 'مدة العقد ودورية الدفع' : 'بيانات البائع')
                    ->state(function (?Model $record) use ($department): string {
                        $deal = $record?->deal;
                        if (! $deal) {
                            return '—';
                        }
                        if ($department === Department::Rental) {
                            $terms = ['daily' => 'يومي', 'monthly' => 'شهري', 'half_yearly' => 'نصف سنوي', 'yearly' => 'سنوي'];
                            $payments = ['daily' => 'يومي', 'monthly' => 'شهري'];

                            return ($terms[$deal->rental_term] ?? '—').' × '.($deal->rental_term_count ?? '—').' — سداد '.($payments[$deal->payment_schedule] ?? '—');
                        }

                        return implode(' — ', array_filter([$deal->seller_name, $deal->seller_phone])) ?: '—';
                    }),
                ...($department === Department::Rental ? [
                    TextEntry::make('deal.effective_end_date')
                        ->label('تاريخ نهاية الإيجار الفعلي')
                        ->date('d/m/Y')
                        ->placeholder('—'),
                ] : []),
                TextEntry::make('deal_commissions_display')
                    ->label('اتفاقات العمولة')
                    ->state(fn (?Model $record): string => $record?->deal?->commissions
                        ?->map(fn (Model $c): string => $c->payer.' → '.$c->recipient.': '.($c->calculation_type === 'percentage' ? $c->agreed_value.'%' : $c->agreed_value.' '.$record->deal->currency).($c->conditions ? ' ('.$c->conditions.')' : ''))
                        ->implode("\n") ?: 'لا توجد اتفاقات مسجلة')
                    ->columnSpanFull(),
                TextEntry::make('deal.notes')
                    ->label('ملاحظات الصفقة')
                    ->placeholder('—')
                    ->columnSpanFull(),
                ...($department === Department::Rental ? [
                    TextEntry::make('deal_renewals_display')
                        ->label('سجل التجديدات')
                        ->html()
                        ->state(function (?Model $record): string {
                            $deal = $record?->deal;
                            if (! $deal) {
                                return '—';
                            }

                            $deal->loadMissing('renewals.creator');
                            if ($deal->renewals->isEmpty()) {
                                return 'لا توجد تجديدات مسجلة';
                            }

                            $terms = ['daily' => 'يومي', 'monthly' => 'شهري', 'half_yearly' => 'نصف سنوي', 'yearly' => 'سنوي'];
                            $payments = ['daily' => 'يومي', 'monthly' => 'شهري'];

                            return $deal->renewals->map(function (Model $renewal) use ($terms, $payments): string {
                                $date = e($renewal->renewal_date?->format('d/m/Y') ?? '—');
                                $term = e(($terms[$renewal->rental_term] ?? $renewal->rental_term).' × '.$renewal->rental_term_count);
                                $payment = e($payments[$renewal->payment_schedule] ?? $renewal->payment_schedule);
                                $value = e(number_format((float) $renewal->agreed_total_value, 2).' '.$renewal->currency);
                                $creator = e($renewal->creator?->name ?? '—');
                                $notes = filled($renewal->notes) ? '<div class="text-xs text-gray-500 mt-1">'.nl2br(e($renewal->notes)).'</div>' : '';

                                return "<div class=\"py-2 border-b border-gray-200 last:border-b-0\"><div class=\"font-medium\">{$date} — {$term} — سداد {$payment} — {$value}</div><div class=\"text-xs text-gray-500\">بواسطة: {$creator}</div>{$notes}</div>";
                            })->implode('');
                        })
                        ->columnSpanFull(),
                ] : []),
            ])
            ->columns(['default' => 1, 'sm' => 2])
            ->visible(fn (?Model $record): bool => $record?->deal !== null);

        $sidebarComponents = [
            Section::make('حالة الطلب')
                ->icon('heroicon-o-arrow-path')
                ->schema([
                    TextEntry::make('status')
                        ->label('الحالة')
                        ->badge()
                        ->color(fn ($state): string => match (self::enumValue($state)) {
                            'active' => 'success',
                            'paused' => 'warning',
                            'closed' => 'gray',
                            default => 'gray',
                        })
                        ->formatStateUsing(fn ($state): string => match (self::enumValue($state)) {
                            'active' => 'نشط',
                            'paused' => 'متوقف مؤقتًا',
                            'closed' => 'مغلق',
                            default => '—',
                        }),
                    TextEntry::make('stage')
                        ->label('المرحلة')
                        ->badge()
                        ->color(fn (?Model $record): string => $record ? SectionRequestResource::stageBadgeColor($record) : 'primary')
                        ->formatStateUsing(fn ($state, ?Model $record): string => $record ? SectionRequestResource::stageDisplay($record, $department) : ($stageOptions[self::enumValue($state) ?? ''] ?? '—'))
                        ->visible(fn (?Model $record): bool => $department !== Department::Rental || ($record?->includesPropertyRental() ?? true)),
                    TextEntry::make('car_stage')
                        ->label(fn (?Model $record): string => $record?->includesPropertyRental() ? 'مرحلة السيارة' : 'المرحلة')
                        ->badge()
                        ->color(fn ($state): string => SectionRequestResource::carStageColor($state))
                        ->formatStateUsing(fn ($state): string => CarRentalRequestStage::tryFrom(self::enumValue($state) ?? '')?->label() ?? '—')
                        ->visible(fn (?Model $record): bool => $department === Department::Rental && (bool) $record?->includesCarRental()),
                    TextEntry::make('pause_reason')
                        ->label('سبب الإيقاف المؤقت')
                        ->placeholder('—')
                        ->visible(fn (?Model $record): bool => $record?->status === RequestStatus::Paused),
                    TextEntry::make('resume_at')
                        ->label('موعد الاستئناف المخطط')
                        ->dateTime('d/m/Y H:i')
                        ->placeholder('—')
                        ->visible(fn (?Model $record): bool => $record?->status === RequestStatus::Paused),
                    TextEntry::make('next_follow_up_at')
                        ->label('موعد المتابعة القادمة')
                        ->icon('heroicon-m-calendar')
                        ->badge()
                        ->color(function ($state, ?Model $record): string {
                            if (! $state) {
                                return 'gray';
                            }
                            if ($record?->status === RequestStatus::Active) {
                                $date = Carbon::parse($state);
                                if ($date->isPast()) {
                                    return 'danger';
                                }
                                if ($date->isToday()) {
                                    return 'warning';
                                }

                                return 'info';
                            }

                            return 'gray';
                        })
                        ->formatStateUsing(function ($state, ?Model $record) {
                            if (! $state) {
                                return 'غير محدد';
                            }
                            $date = Carbon::parse($state);
                            $presenter = app(DateTimePresenter::class);
                            $formatted = $presenter->bidi(
                                $record?->status === RequestStatus::Active
                                    ? $presenter->formatRelativeDateTime($state, now())
                                    : $presenter->formatDateTime($state),
                            )->toHtml();
                            if ($record?->status === RequestStatus::Active) {
                                if ($date->isPast()) {
                                    return new HtmlString($formatted.' ('.e('متأخرة').')');
                                }
                            }

                            return new HtmlString($formatted);
                        })
                        ->html(),
                ])
                ->columns(1),

            Section::make('المسؤولية')
                ->icon('heroicon-o-identification')
                ->schema([
                    TextEntry::make('owner.name')
                        ->label('الموظف المسؤول')
                        ->icon('heroicon-m-user-circle')
                        ->weight(FontWeight::SemiBold)
                        ->placeholder('غير محدد'),
                    TextEntry::make('pending_reassignment')
                        ->label('نقل المسؤولية')
                        ->badge()
                        ->color('warning')
                        ->state('طلب نقل معلق')
                        ->visible(fn (?Model $record): bool => (int) ($record?->pending_reassignment_count ?? 0) > 0),
                    TextEntry::make('created_at')
                        ->label('تاريخ التسجيل')
                        ->icon('heroicon-m-calendar')
                        ->formatStateUsing(fn ($state) => app(DateTimePresenter::class)->bidi(app(DateTimePresenter::class)->formatDateTime($state)))
                        ->html(),
                    TextEntry::make('updated_at')
                        ->label('آخر تحديث')
                        ->icon('heroicon-m-clock')
                        ->formatStateUsing(fn ($state) => app(DateTimePresenter::class)->bidi(app(DateTimePresenter::class)->formatDateTime($state)))
                        ->html(),
                ])
                ->columns(1),

            Section::make('سجل النشاط')
                ->icon('heroicon-o-chart-bar')
                ->schema([
                    TextEntry::make('activities_count')
                        ->label('التواصل')
                        ->icon('heroicon-m-phone-arrow-up-right')
                        ->badge()
                        ->color('gray')
                        ->state(fn (?Model $record): int => (int) ($record?->activities_count ?? $record?->activities()->count() ?? 0)),
                    TextEntry::make('recommendations_count')
                        ->label('الترشيحات')
                        ->icon('heroicon-m-document-magnifying-glass')
                        ->badge()
                        ->color('gray')
                        ->state(fn (?Model $record): int => (int) ($record?->recommendations_count ?? $record?->recommendations()->count() ?? 0))
                        ->visible(fn (?Model $record): bool => $department !== Department::Rental || ($record?->includesPropertyRental() ?? true)),
                    TextEntry::make('viewings_count')
                        ->label('المعاينات')
                        ->icon('heroicon-m-eye')
                        ->badge()
                        ->color('gray')
                        ->state(fn (?Model $record): int => (int) ($record?->viewings_count ?? $record?->viewings()->count() ?? 0))
                        ->visible(fn (?Model $record): bool => $department !== Department::Rental || ($record?->includesPropertyRental() ?? true)),
                    TextEntry::make('deal_status')
                        ->label('الصفقة')
                        ->icon('heroicon-m-check-badge')
                        ->badge()
                        ->color(fn (?Model $record): string => $record?->deal ? 'success' : 'gray')
                        ->state(fn (?Model $record): string => $record?->deal ? 'منجزة' : 'لا توجد')
                        ->visible(fn (?Model $record): bool => $department !== Department::Rental || ($record?->includesPropertyRental() ?? true)),
                ])
                ->columns(2),
        ];

        return $schema->columns(1)->components([
            Grid::make(['default' => 1, 'lg' => 3])
                ->columnSpanFull()
                ->schema([
                    Group::make($mainComponents)
                        ->columnSpan(['default' => 1, 'lg' => 2]),
                    Group::make($sidebarComponents)
                        ->columnSpan(['default' => 1, 'lg' => 1]),
                ]),
        ]);
    }

    /** @return array<string, string> */
    public static function stageOptions(Department $department): array
    {
        return [
            'unit_search' => 'بحث عن وحدات',
            'recommendation' => 'ترشيح',
            'viewing' => 'معاينة',
            'negotiation' => 'تفاوض',
        ];
    }

    /** @return array<string, string> */
    public static function unitTypeOptions(): array
    {
        return [
            RequestUnitType::Apartment->value => 'شقة',
            RequestUnitType::Studio->value => 'استوديو',
            RequestUnitType::Villa->value => 'فيلا',
            RequestUnitType::Other->value => 'أخرى',
        ];
    }

    /** @return array<string, string> */
    private static function rentalTermOptions(): array
    {
        return [
            RentalTerm::Daily->value => 'يومي',
            RentalTerm::Monthly->value => 'شهري',
            RentalTerm::HalfYearly->value => 'نصف سنوي',
            RentalTerm::Yearly->value => 'سنوي',
        ];
    }

    private static function selectedServiceType(mixed $state): RentalRequestServiceType
    {
        if ($state instanceof RentalRequestServiceType) {
            return $state;
        }

        return RentalRequestServiceType::tryFrom((string) $state) ?? RentalRequestServiceType::Property;
    }

    /** @return array<string, string> */
    private static function finishingOptions(bool $includeLegacy = false, mixed $current = null): array
    {
        $options = RentalFurnishingType::options();
        $currentValue = self::enumValue($current);

        if ($includeLegacy && filled($currentValue) && ! array_key_exists($currentValue, $options)) {
            $options[$currentValue] = self::legacyFinishingLabel($currentValue);
        }

        return $options;
    }

    private static function legacyFinishingLabel(string $value): string
    {
        return 'قيمة قديمة — '.match ($value) {
            FinishingLevel::Unfinished->value => 'بدون تشطيب',
            FinishingLevel::HalfFinished->value => 'نصف تشطيب',
            FinishingLevel::UltraSuperLux->value => 'ألترا سوبر لوكس',
            FinishingLevel::Smart->value => 'ذكي',
            default => $value,
        };
    }

    /** @return array<string, string> */
    private static function booleanPreferenceOptions(string $yes, string $no): array
    {
        return ['1' => $yes, '0' => $no];
    }

    /** @return array<string, string> */
    private static function floorPreferenceOptions(): array
    {
        return [
            FloorPreference::Ground->value => 'أرضي',
            FloorPreference::Low->value => 'أدوار منخفضة',
            FloorPreference::Middle->value => 'أدوار متوسطة',
            FloorPreference::High->value => 'أدوار مرتفعة',
            FloorPreference::Top->value => 'أخير',
            FloorPreference::NoPreference->value => 'لا يفرق',
        ];
    }

    private static function brokerPrimaryPhone(?Model $record): ?string
    {
        $broker = $record?->broker;
        if ($broker) {
            return $broker->primaryPhone()?->phone_e164;
        }

        $snapshot = collect($record?->broker_phone_numbers_snapshot ?? [])
            ->first(fn (mixed $phone): bool => (bool) data_get($phone, 'is_primary'));

        return data_get($snapshot, 'phone_e164') ?: $record?->broker_phone_snapshot;
    }

    private static function enumValue(mixed $state): ?string
    {
        if ($state instanceof \BackedEnum) {
            return (string) $state->value;
        }

        return is_string($state) ? $state : null;
    }

    private static function formatBudget(mixed $amount, ?string $currency): string
    {
        if ($amount === null || $amount === '') {
            return '—';
        }

        return number_format((float) $amount, 2).' '.($currency === 'USD' ? 'USD' : 'ج.م');
    }
}
