<?php

namespace App\Filament\Support;

use App\Enums\ContactActivityChannel;
use App\Enums\CustomerFollowUpCategory;
use App\Enums\Department;
use App\Models\RentalCustomer;
use App\Models\RentalDeal;
use App\Models\ResaleCustomer;
use App\Models\ResaleDeal;
use App\Models\User;
use App\Services\CustomerFollowUpService;
use App\Support\RecordCode;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class CustomerFollowUpResource extends Resource
{
    abstract public static function department(): Department;

    protected static function fixedCategoryFilter(): ?string
    {
        return null;
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->canWorkInDepartment(static::department()) ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        $actor = auth()->user();

        $query = parent::getEloquentQuery()
            ->with(['customer.phoneNumbers', 'owner', 'request.broker.phoneNumbers', 'deal.commissions', 'deal.renewals.creator', 'activities.actor', 'activities.deal'])
            ->withCount('activities')
            ->where(function (Builder $query): Builder {
                return $query->whereNull('legacy_customer_id')
                    ->orWhereDoesntHave('customer.requests');
            })
            ->when(
                ! $actor instanceof User || ! $actor->canWorkInDepartment(static::department()),
                fn (Builder $query): Builder => $query->whereRaw('1 = 0'),
            );

        if ($fixedCategory = static::fixedCategoryFilter()) {
            static::applyCategoryFilter($query, $fixedCategory);
        }

        return $query;
    }

    public static function getNavigationBadge(): ?string
    {
        $actor = auth()->user();
        if (! $actor instanceof User || ! $actor->canWorkInDepartment(static::department())) {
            return null;
        }

        $count = static::getEloquentQuery()
            ->whereNotNull('category')
            ->where('next_follow_up_at', '<=', now()->endOfDay())
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $actor = auth()->user();
        if (! $actor instanceof User || ! $actor->canWorkInDepartment(static::department())) {
            return null;
        }

        $overdueCount = static::getEloquentQuery()
            ->whereNotNull('category')
            ->where('next_follow_up_at', '<', now())
            ->count();

        return $overdueCount > 0 ? 'danger' : 'warning';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->searchPlaceholder('بحث بالعميل أو المالك...')
            ->filtersFormMaxHeight('24rem')
            ->columnManagerMaxHeight('24rem')
            ->headerActions(
                (static::fixedCategoryFilter() === null || static::fixedCategoryFilter() === CustomerFollowUpCategory::LegacyWithoutRequest->value)
                    ? [self::startCustomerFollowUpHeaderAction()]
                    : [],
            )
            ->columns([
                TextColumn::make('customer_code')
                    ->label('كود العميل')
                    ->state(fn (Model $record): ?string => RecordCode::customer(static::department(), $record->customer_id))
                    ->extraHeaderAttributes(['class' => 'whitespace-nowrap'])
                    ->extraCellAttributes(['class' => 'record-code-cell whitespace-nowrap'])
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderBy('customer_id', $direction))
                    ->searchable(query: fn (Builder $query, string $search): Builder => RecordCode::applySearch($query, $search, static::department(), RecordCode::TYPE_CUSTOMER, 'customer_id')),

                TextColumn::make('customer.name')
                    ->label('العميل / الوسيط')
                    ->state(fn (Model $record): ?string => $record->customer?->name ?? ($record->request?->broker?->name ?? $record->request?->broker_name_snapshot))
                    ->description(fn (Model $record): ?string => $record->customer ? null : 'عن طريق وسيط')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('category')
                    ->label('تصنيف المتابعة')
                    ->state(fn (Model $record): string => static::isHistoryOnlyRecord($record)
                        ? 'سجل تاريخي للقراءة فقط'
                        : static::categoryDisplayLabel($record))
                    ->badge()
                    ->color(fn (Model $record): string => static::isHistoryOnlyRecord($record)
                        ? 'gray'
                        : static::categoryDisplayColor($record))
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderByRaw("next_follow_up_at IS NULL ASC, next_follow_up_at {$direction}")),

                TextColumn::make('request_code')
                    ->label('الطلب المرتبط')
                    ->state(fn (Model $record): ?string => RecordCode::request(static::department(), $record->request_id))
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('deal_summary')
                    ->label('الصفقة')
                    ->state(fn (Model $record): ?string => $record->deal
                        ? app(\App\Support\DateTimePresenter::class)->bidiText(app(\App\Support\DateTimePresenter::class)->formatDate($record->deal->deal_date)).' — '.number_format((float) $record->deal->agreed_total_value, 2).' '.$record->deal->currency
                        : null)
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('customer_primary_phone')
                    ->label('الهاتف الأساسي')
                    ->state(fn (Model $record): ?string => $record->customer?->primaryPhone()?->phone_e164
                        ?? $record->request?->broker?->primaryPhone()?->phone_e164
                        ?? $record->request?->broker_phone_snapshot)
                    ->description(fn (Model $record): ?string => ($count = $record->customer?->phoneNumbers?->where('is_primary', false)->count() ?? 0) > 0
                        ? "{$count} رقم إضافي"
                        : null)
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query->whereHas(
                        'customer.phoneNumbers',
                        fn (Builder $phones): Builder => $phones->where('phone_e164', 'like', "%{$search}%"),
                    ))
                    ->extraCellAttributes(['class' => 'whitespace-nowrap']),

                TextColumn::make('owner.name')
                    ->label('المسؤول')
                    ->placeholder('—')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('activities_count')
                    ->label('التواصل')
                    ->badge()
                    ->color('info')
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderByRaw("next_follow_up_at IS NULL ASC, next_follow_up_at {$direction}")),

                TextColumn::make('next_follow_up_at')
                    ->label('المتابعة / التاريخ المحفوظ')
                    ->formatStateUsing(function ($state, Model $record) {
                        if (! $state) {
                            return '—';
                        }
                        $date = Carbon::parse($state);
                        $presenter = app(\App\Support\DateTimePresenter::class);
                        $formatted = $presenter->formatRelativeDateTime($state, now());
                        if (static::isHistoryOnlyRecord($record)) {
                            return new \Illuminate\Support\HtmlString(
                                e('تاريخ محفوظ • ').$presenter->bidi($formatted)->toHtml(),
                            );
                        }
                        if ($date->isPast()) {
                            return new \Illuminate\Support\HtmlString(
                                e('متأخرة • ').$presenter->bidi($formatted)->toHtml(),
                            );
                        }

                        return $presenter->bidi($formatted);
                    })
                    ->html()
                    ->badge()
                    ->color(function ($state, Model $record): string {
                        if (! $state || static::isHistoryOnlyRecord($record)) {
                            return 'gray';
                        }
                        $date = Carbon::parse($state);
                        if ($date->isPast()) {
                            return 'danger';
                        }
                        if ($date->isToday()) {
                            return 'warning';
                        }

                        return 'success';
                    })
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderByRaw("next_follow_up_at IS NULL ASC, next_follow_up_at {$direction}")),

                TextColumn::make('created_at')
                    ->label('تاريخ البدء')
                    ->formatStateUsing(fn ($state) => app(\App\Support\DateTimePresenter::class)->bidi(app(\App\Support\DateTimePresenter::class)->formatDate($state)))
                    ->html()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters(array_values(array_filter([
                static::fixedCategoryFilter() === null
                    ? SelectFilter::make('category')
                        ->label('تصنيف المتابعة')
                        ->options(static::categoryFilterOptions())
                        ->query(fn (Builder $query, array $data): Builder => filled($data['value'] ?? null)
                            ? static::applyCategoryFilter($query, (string) $data['value'])
                            : $query)
                    : null,

                SelectFilter::make('urgency')
                    ->label('حالة المتابعة')
                    ->options([
                        'overdue' => 'متأخرة',
                        'today' => 'اليوم',
                        'upcoming' => 'قادمة',
                        'unscheduled' => 'بدون موعد',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;
                        $now = now();

                        return match ($value) {
                            'overdue' => static::actionableFollowUpsQuery($query)->where('next_follow_up_at', '<', $now),
                            'today' => static::actionableFollowUpsQuery($query)->whereBetween('next_follow_up_at', [$now, $now->copy()->endOfDay()]),
                            'upcoming' => static::actionableFollowUpsQuery($query)->where('next_follow_up_at', '>', $now->copy()->endOfDay()),
                            'unscheduled' => static::actionableFollowUpsQuery($query)->whereNull('next_follow_up_at'),
                            default => $query,
                        };
                    }),

                SelectFilter::make('owner_user_id')
                    ->label('المسؤول')
                    ->options(fn (): array => User::query()
                        ->where('is_company_manager', true)
                        ->orWhereHas('departmentMemberships', fn ($q) => $q->where('department', static::department()->value))
                        ->pluck('name', 'id')
                        ->all())
                    ->searchable(),
            ])))
            ->recordActions([
                Action::make('viewRequest')
                    ->label('عرض الطلب')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(function (Model $record): ?string {
                        if (! $record->request_id) {
                            return null;
                        }

                        return static::department() === Department::Rental
                            ? \App\Filament\Resources\RentalRequests\RentalRequestResource::getUrl('view', ['record' => $record->request_id])
                            : \App\Filament\Resources\ResaleRequests\ResaleRequestResource::getUrl('view', ['record' => $record->request_id]);
                    })
                    ->visible(fn (Model $record): bool => $record->request_id !== null),
                Action::make('openWhatsApp')
                    ->label('فتح WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->iconButton()
                    ->tooltip('فتح WhatsApp')
                    ->url(fn (Model $record): string => static::whatsAppUrl($record->customer?->primaryPhone()?->phone_e164))
                    ->openUrlInNewTab()
                    ->visible(fn (Model $record): bool => static::hasValidWhatsAppPhone($record->customer?->primaryPhone()?->phone_e164)),

                Action::make('viewContactPhoneNumbers')
                    ->label('أرقام الهاتف')
                    ->icon('heroicon-o-phone')
                    ->iconButton()
                    ->tooltip('عرض كل أرقام الهاتف')
                    ->modalHeading(fn (Model $record): string => "أرقام الهاتف: {$record->customer?->name}")
                    ->modalContent(fn (Model $record) => view('filament.modals.contact-phone-numbers', [
                        'phones' => $record->customer?->phoneNumbers ?? collect(),
                    ]))
                    ->visible(fn (Model $record): bool => $record->customer?->phoneNumbers?->isNotEmpty() ?? false)
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق')
                    ->action(fn () => null),

                Action::make('recordCustomerFollowUpActivity')
                    ->label('تسجيل تواصل')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->color('primary')
                    ->iconButton()
                    ->tooltip('تسجيل تواصل')
                    ->modalHeading(fn (Model $record): string => "تسجيل تواصل: {$record->customer?->name}")
                    ->modalSubmitActionLabel('تسجيل التواصل')
                    ->visible(fn (Model $record): bool => $record->category instanceof CustomerFollowUpCategory)
                    ->schema([
                        Select::make('deal_id')
                            ->label('الصفقة المرتبطة')
                            ->options(fn (Model $record): array => static::dealOptionsFor($record))
                            ->searchable(),
                        Select::make('channel')
                            ->label('وسيلة التواصل')
                            ->options(collect(ContactActivityChannel::cases())->mapWithKeys(fn (ContactActivityChannel $channel): array => [$channel->value => $channel->label()])->all())
                            ->required(),
                        DateTimePicker::make('occurred_at')
                            ->label('وقت التواصل')
                            ->default(now())
                            ->native(false)
                            ->seconds(false)
                            ->maxDate(now())
                            ->required(),
                        Textarea::make('result')
                            ->label('نتيجة التواصل')
                            ->rows(3)
                            ->required()
                            ->maxLength(10000),
                        Textarea::make('notes')
                            ->label('ملاحظات')
                            ->rows(2)
                            ->maxLength(10000),
                        Textarea::make('referral_details')
                            ->label('إحالة أو فرصة مستقبلية')
                            ->rows(2)
                            ->maxLength(10000),
                        DateTimePicker::make('next_follow_up_at')
                            ->label('المتابعة القادمة')
                            ->native(false)
                            ->seconds(false)
                            ->minDate(today())
                            ->rule('after:now')
                            ->validationMessages(['after' => 'يجب أن يكون الموعد بعد الوقت الحالي.']),
                    ])
                    ->action(function (Model $record, array $data, Schema $schema): void {
                        $actor = auth()->user();
                        abort_unless($actor instanceof User, 403);
                        FilamentValidationHandler::run(
                            fn () => app(CustomerFollowUpService::class)->recordActivity($actor, static::department(), $record->customer_id !== null ? (int) $record->customer_id : null, (int) $record->getKey(), $data),
                            $schema,
                            'تعذر تسجيل التواصل',
                        );
                    })
                    ->successNotificationTitle('تم تسجيل التواصل وتحديث موعد المتابعة'),

                ActionGroup::make([
                    Action::make('customerFollowUpHistory')
                        ->label('سجل متابعة العميل')
                        ->icon('heroicon-o-clock')
                        ->modalHeading(fn (Model $record): string => "سجل متابعة العميل: {$record->customer?->name}")
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('إغلاق')
                        ->modalContent(fn (Model $record) => view('filament.modals.customer-follow-up-history', [
                            'customerFollowUp' => $record,
                        ])),

                    Action::make('reassignOwner')
                        ->label('تغيير المسؤول')
                        ->icon('heroicon-o-user-plus')
                        ->modalHeading(fn (Model $record): string => "تغيير مسؤول المتابعة: {$record->customer?->name}")
                        ->modalSubmitActionLabel('حفظ المسؤول الجديد')
                        ->schema([
                            Select::make('owner_user_id')
                                ->label('المسؤول الجديد')
                                ->options(fn (): array => User::query()
                                    ->where('is_company_manager', true)
                                    ->orWhereHas('departmentMemberships', fn ($q) => $q->where('department', static::department()->value))
                                    ->pluck('name', 'id')
                                    ->all())
                                ->required()
                                ->searchable(),
                        ])
                        ->visible(fn (Model $record): bool => $record->category instanceof CustomerFollowUpCategory
                            && (auth()->user()?->canManageDepartment(static::department()) ?? false))
                        ->action(function (Model $record, array $data, Schema $schema): void {
                            $actor = auth()->user();
                            abort_unless($actor instanceof User, 403);
                            FilamentValidationHandler::run(
                                fn () => app(\App\Services\CustomerFollowUpService::class)->reassignOwner(
                                    $actor,
                                    static::department(),
                                    (int) $record->getKey(),
                                    (int) $data['owner_user_id'],
                                ),
                                $schema,
                                'تعذر تغيير المسؤول',
                            );
                        })
                        ->successNotificationTitle('تم تحديث المسؤول'),
                ]),
            ])
            ->defaultSort('next_follow_up_at', 'asc');
    }

    public static function startCustomerFollowUpHeaderAction(): Action
    {
        return Action::make('startCustomerFollowUp')
            ->label('بدء متابعة العميل')
            ->icon('heroicon-o-plus-circle')
            ->modalHeading('بدء سجل متابعة لعميل قديم')
            ->modalSubmitActionLabel('بدء المتابعة')
            ->schema([
                Select::make('customer_id')
                    ->label('العميل')
                    ->options(function (): array {
                        $customerClass = static::department() === Department::Rental ? RentalCustomer::class : ResaleCustomer::class;

                        return $customerClass::query()
                            ->whereDoesntHave('requests')
                            ->whereDoesntHave('customerFollowUps', fn (Builder $query): Builder => $query->whereNotNull('legacy_customer_id'))
                            ->pluck('name', 'id')
                            ->all();
                    })
                    ->helperText('يظهر فقط العملاء القدامى الذين لا توجد لهم طلبات مسجلة ولم تبدأ متابعتهم بعد.')
                    ->required()
                    ->searchable(),
            ])
            ->action(function (array $data, Schema $schema): void {
                $actor = auth()->user();
                abort_unless($actor instanceof User, 403);
                FilamentValidationHandler::run(
                    fn () => app(CustomerFollowUpService::class)->startForCustomer($actor, static::department(), (int) $data['customer_id']),
                    $schema,
                    'تعذر بدء المتابعة',
                );
            })
            ->successNotificationTitle('تم بدء سجل المتابعة بنجاح');
    }

    /** @return array<int, string> */
    protected static function dealOptionsFor(Model $record): array
    {
        if (! $record->request_id || $record->category !== CustomerFollowUpCategory::Successful) {
            return [];
        }

        $dealClass = static::department() === Department::Rental ? RentalDeal::class : ResaleDeal::class;

        return $dealClass::query()
            ->where('customer_id', $record->customer_id)
            ->where('request_id', $record->request_id)
            ->orderByDesc('deal_date')
            ->get()
            ->mapWithKeys(fn (Model $deal): array => [$deal->id => app(\App\Support\DateTimePresenter::class)->bidiText(app(\App\Support\DateTimePresenter::class)->formatDate($deal->deal_date)).' — '.number_format((float) $deal->agreed_total_value, 2).' '.$deal->currency])
            ->all();
    }

    public static function rentalEndDate(?Model $deal): ?Carbon
    {
        if (! $deal || ! $deal->deal_date || ! $deal->rental_term) {
            return null;
        }

        $count = max(1, (int) ($deal->rental_term_count ?? 1));
        $start = Carbon::parse($deal->deal_date)->startOfDay();

        return match ((string) $deal->rental_term) {
            'daily' => $start->copy()->addDays($count),
            'monthly' => $start->copy()->addMonths($count),
            'half_yearly' => $start->copy()->addMonths($count * 6),
            'yearly' => $start->copy()->addYears($count),
            default => null,
        };
    }

    public static function isInRentalPeriod(Model $record): bool
    {
        return static::department() === Department::Rental
            && $record->category === CustomerFollowUpCategory::Successful
            && $record->deal instanceof RentalDeal
            && $record->deal->isCurrentlyInRentalPeriod();
    }

    public static function categoryDisplayLabel(Model $record): string
    {
        if (static::department() === Department::Rental) {
            return match ($record->category) {
                CustomerFollowUpCategory::Successful => static::isInRentalPeriod($record)
                    ? 'العملاء في فترة الإيجار'
                    : 'العملاء المستأجرة',
                CustomerFollowUpCategory::Unsuccessful => 'عملاء لم يتم التأجير لهم',
                CustomerFollowUpCategory::LegacyWithoutRequest => 'العملاء بدون طلب',
                default => 'سجل تاريخي غير مصنف',
            };
        }

        return match ($record->category) {
            CustomerFollowUpCategory::Successful => 'تم البيع',
            CustomerFollowUpCategory::Unsuccessful => 'لم يتم البيع',
            CustomerFollowUpCategory::LegacyWithoutRequest => 'عميل بدون طلب',
            default => 'سجل تاريخي غير مصنف',
        };
    }

    public static function categoryDisplayColor(Model $record): string
    {
        if (static::isInRentalPeriod($record)) {
            return 'warning';
        }

        return match ($record->category) {
            CustomerFollowUpCategory::Successful => 'success',
            CustomerFollowUpCategory::Unsuccessful => 'danger',
            CustomerFollowUpCategory::LegacyWithoutRequest => 'info',
            default => 'gray',
        };
    }

    /** @return array<string, string> */
    public static function categoryFilterOptions(): array
    {
        if (static::department() === Department::Rental) {
            return [
                'rented_completed' => 'العملاء المستأجرة',
                'unsuccessful' => 'عملاء لم يتم التأجير لهم',
                'in_rental_period' => 'العملاء في فترة الإيجار',
                'legacy_without_request' => 'العملاء بدون طلب',
            ];
        }

        return [
            CustomerFollowUpCategory::Successful->value => 'تم البيع',
            CustomerFollowUpCategory::Unsuccessful->value => 'لم يتم البيع',
            CustomerFollowUpCategory::LegacyWithoutRequest->value => 'عميل بدون طلب',
        ];
    }

    public static function applyCategoryFilter(Builder $query, string $value): Builder
    {
        if (static::department() !== Department::Rental) {
            return $query->where('category', $value);
        }

        if (in_array($value, ['in_rental_period', 'rented_completed'], true)) {
            $today = today()->toDateString();
            $query->where('category', CustomerFollowUpCategory::Successful->value);

            return $value === 'in_rental_period'
                ? $query->whereHas('deal', fn (Builder $dealQuery): Builder => $dealQuery->whereNotNull('effective_end_date')->whereDate('effective_end_date', '>=', $today))
                : $query->where(fn (Builder $q): Builder => $q
                    ->whereNull('deal_id')
                    ->orWhereHas('deal', fn (Builder $dealQuery): Builder => $dealQuery->whereNull('effective_end_date')->orWhereDate('effective_end_date', '<', $today)));
        }

        return $query->where('category', $value);
    }

    protected static function isHistoryOnlyRecord(Model $record): bool
    {
        return $record->category === null
            || ($record->legacy_customer_id && ($record->customer?->requests()->exists() ?? false));
    }

    private static function actionableFollowUpsQuery(Builder $query): Builder
    {
        return $query
            ->whereNotNull('category')
            ->where(fn (Builder $caseQuery): Builder => $caseQuery
                ->whereNull('legacy_customer_id')
                ->orWhereDoesntHave('customer.requests'));
    }

    protected static function hasValidWhatsAppPhone(?string $phone): bool
    {
        return is_string($phone) && preg_match('/^\+[1-9]\d{7,14}$/', $phone) === 1;
    }

    protected static function whatsAppUrl(?string $phone): string
    {
        abort_unless(static::hasValidWhatsAppPhone($phone), 404);

        return 'https://wa.me/'.substr((string) $phone, 1);
    }
}
