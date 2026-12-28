<?php

namespace App\Filament\Support;

use App\Enums\CarRentalBudgetBasis;
use App\Enums\Department;
use App\Models\AuditEvent;
use App\Models\RentalRequest;
use App\Models\User;
use App\Support\DateTimePresenter;
use App\Support\PhoneCountries;
use App\Support\RecordCode;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** @extends resource<AuditEvent> */
abstract class AuditEventResource extends Resource
{
    protected static ?string $model = AuditEvent::class;

    /** @var array<string, string> */
    private const EVENT_LABELS = [
        'broker.created' => 'إضافة وسيط',
        'broker.updated' => 'تعديل وسيط',
        'broker.deleted' => 'حذف وسيط',
        'area.created' => 'إضافة منطقة',
        'area.archived' => 'أرشفة منطقة',
        'area.restored' => 'استعادة منطقة',
        'rental_area.created' => 'إضافة منطقة إيجار',
        'resale_area.created' => 'إضافة منطقة بيع',
        'close_reason.created' => 'إضافة تصنيف إغلاق',
        'close_reason.activation_changed' => 'تغيير إتاحة تصنيف الإغلاق',
        'close_reason.renamed' => 'تعديل تصنيف إغلاق',
        'close_reason.deleted' => 'حذف تصنيف إغلاق',
        'customer.created' => 'إضافة عميل',
        'customer.updated' => 'تعديل عميل',
        'customer.archived' => 'أرشفة عميل',
        'customer.restored' => 'استعادة عميل',
        'request.created' => 'إنشاء طلب',
        'request.details_updated' => 'تعديل طلب',
        'request.customer_linked' => 'ربط عميل بالطلب',
        'request.stage_changed' => 'تغيير مرحلة طلب',
        'request.car_stage_changed' => 'تغيير مرحلة تأجير السيارة',
        'request.status_changed' => 'تغيير حالة طلب',
        'request.auto_resumed' => 'استئناف تلقائي لطلب',
        'request.follow_up_changed' => 'تغيير موعد متابعة',
        'contact.activity_recorded' => 'تسجيل تواصل على طلب',
        'request.reassignment.requested' => 'طلب إعادة تعيين',
        'request.reassignment.approved' => 'الموافقة على إعادة التعيين',
        'request.reassignment.rejected' => 'رفض إعادة التعيين',
        'request.reassignment.cancelled' => 'إلغاء طلب إعادة التعيين',
        'request.reassignment.direct' => 'إعادة تعيين مباشرة',
        'contact_change.requested' => 'طلب تعديل بيانات عميل أو وسيط',
        'contact_change.approved' => 'الموافقة على تعديل بيانات',
        'contact_change.rejected' => 'رفض تعديل بيانات',
        'contact_change.cancelled' => 'إلغاء طلب تعديل بيانات',
        'lead_source.created' => 'إضافة مصدر وصول',
        'lead_source.activation_changed' => 'تغيير إتاحة مصدر وصول',
        'lead_source.classified' => 'تصنيف مصدر وصول قديم',
        'deal.created' => 'إنشاء صفقة',
        'deal.renewed' => 'تجديد صفقة إيجار',
        'recommendation.created' => 'إضافة ترشيح',
        'recommendation.updated' => 'تعديل ترشيح',
        'recommendation.status_changed' => 'تغيير حالة ترشيح',
        'field_inspection.recorded' => 'تسجيل فحص الشقة',
        'viewing.attempt_created' => 'تسجيل محاولة معاينة',
        'viewing.scheduled' => 'تحديد موعد معاينة',
        'viewing.completed' => 'تأكيد إتمام معاينة',
        'viewing.postponed' => 'تأجيل معاينة',
        'viewing.cancelled' => 'إلغاء معاينة',
        'viewing.result_recorded' => 'تسجيل نتيجة معاينة',
        'aftercare.started' => 'بدء متابعة العميل',
        'aftercare.activity.recorded' => 'تسجيل تواصل ضمن متابعة العميل',
        'customer_follow_up.started' => 'بدء متابعة العميل',
        'customer_follow_up.activity.recorded' => 'تسجيل تواصل ضمن متابعة العميل',
        'customer_follow_up.owner_changed' => 'تغيير مسؤول متابعة العميل',
        'staff.employee_created' => 'إضافة موظف',
        'staff.employee_updated' => 'تعديل موظف',
        'staff.manager_created' => 'إضافة مدير شركة',
        'staff.account_deactivated' => 'تعطيل حساب موظف',
        'staff.account_reactivated' => 'إعادة تفعيل حساب موظف',
        'staff.mfa_disabled' => 'تعطيل المصادقة الثنائية',
    ];

    /** @var array<string, string> */
    private const FIELD_LABELS = [
        'name' => 'الاسم',
        'phone_e164' => 'الهاتف',
        'phone_country' => 'رمز الدولة',
        'phones' => 'أرقام الهاتف',
        'type' => 'تصنيف المصدر',
        'owner_user_id' => 'معرّف المسؤول',
        'new_owner_user_id' => 'معرّف المسؤول الجديد',
        'target_user_id' => 'معرّف المسؤول المستهدف',
        'requested_by' => 'معرّف مقدم الطلب',
        'decided_by' => 'معرّف متخذ القرار',
        'status' => 'الحالة',
        'reassignment_id' => 'معرّف طلب إعادة التعيين',
        'change_request_id' => 'معرّف طلب التعديل',
        'customer_id' => 'معرّف العميل',
        'broker_id' => 'معرّف الوسيط',
        'stage' => 'المرحلة',
        'car_stage' => 'مرحلة السيارة',
        'service_type' => 'نوع الخدمة',
        'car_driver_option' => 'خدمة السائق',
        'car_pickup_date' => 'تاريخ استلام السيارة',
        'car_return_date' => 'تاريخ إعادة السيارة',
        'car_type_preference' => 'نوع السيارة المفضل',
        'car_budget_declared' => 'ميزانية السيارة التي ذكرها العميل',
        'car_budget_targeted' => 'تقدير ميزانية السيارة',
        'car_budget_currency' => 'عملة ميزانية السيارة',
        'car_budget_basis' => 'طريقة احتساب الميزانية',
        'outcome' => 'النتيجة',
        'next_follow_up_at' => 'موعد المتابعة',
        'occurred_at' => 'وقت التواصل',
        'scheduled_at' => 'موعد المعاينة',
        'inspected_at' => 'وقت الفحص',
        'closed_at' => 'تاريخ الإغلاق',
        'deal_date' => 'تاريخ الصفقة',
        'is_active' => 'مفعل',
        'archived' => 'مؤرشف',
        'governorate' => 'المحافظة',
        'department_access' => 'صلاحية القسم',
        'is_company_manager' => 'مدير شركة',
        'can_add_rental_areas' => 'إمكانية إضافة مناطق إيجار',
        'email_changed' => 'تغيير البريد الإلكتروني',
        'email_set' => 'تسجيل البريد الإلكتروني',
        'avatar_changed' => 'تغيير الصورة الشخصية',
        'mfa_enabled' => 'المصادقة الثنائية',
        'nationality' => 'الجنسية',
        'dealing_method' => 'طريقة التعامل',
        'lead_source_id' => 'معرّف مصدر الوصول',
        'lead_source_other' => 'تفصيل مصدر الوصول',
        'lead_source_referrer_unknown' => 'اسم المُحيل غير معروف',
        'from' => 'من',
        'to' => 'إلى',
        'result' => 'النتيجة',
        'channel' => 'قناة التواصل',
        'recommendation_id' => 'معرّف الترشيح',
        'request_id' => 'معرّف الطلب',
        'activity_id' => 'معرّف سجل التواصل',
        'deal_id' => 'معرّف الصفقة',
        'renewal_date' => 'تاريخ التجديد',
        'follow_up_id' => 'معرّف المتابعة',
        'category' => 'الفئة',
        'unit_code' => 'كود الوحدة',
        'listing_code' => 'كود الإعلان',
        'unit_type' => 'نوع الوحدة',
        'unit_area' => 'المساحة (م²)',
        'location_description' => 'وصف الموقع',
        'asking_price' => 'السعر المعروض',
        'notes' => 'ملاحظات',
        'currency' => 'العملة',
        'agreed_total_value' => 'قيمة الصفقة الإجمالية',
        'rental_term' => 'نظام الإيجار',
        'rental_term_count' => 'مدة الإيجار',
        'payment_schedule' => 'جدول السداد',
        'password_changed' => 'تغيير كلمة المرور',
        'photo_match' => 'مطابقة الصور',
        'has_observed_defects' => 'تسجيل عيوب',
        'contact_role' => 'صفة جهة التواصل',
        'appointment_status' => 'حالة المعاينة',
        'rescheduled_from_id' => 'المحاولة السابقة',
        'broker_link_confirmed' => 'تم تأكيد ربط وسيط الطلب',
        'linked_broker_id' => 'معرّف وسيط الطلب',
    ];

    /** @var array<string, string> */
    private const STAGE_LABELS = [
        'intake' => 'استقبال',
        'qualification' => 'تأهيل',
        'unit_search' => 'بحث عن وحدات',
        'recommendation' => 'ترشيح',
        'viewing' => 'معاينة',
        'negotiation' => 'تفاوض',
        'car_intake' => 'استقبال',
        'car_follow_up' => 'متابعة',
        'car_rented' => 'تم التأجير',
        'car_unfulfilled' => 'لم يتم التأجير',
    ];

    abstract public static function department(): Department;

    public static function getEloquentQuery(): Builder
    {
        $actor = auth()->user();

        return parent::getEloquentQuery()
            ->with('actor')
            ->where('department', static::department()->value)
            ->when(
                ! $actor instanceof User,
                fn (Builder $query): Builder => $query->whereRaw('1 = 0'),
            )
            ->when(
                $actor instanceof User && ! $actor->canManageDepartment(static::department()),
                fn (Builder $query): Builder => $query->where('actor_user_id', $actor->id),
            );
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

    /** @return array<string, string> */
    public static function eventOptions(): array
    {
        return self::EVENT_LABELS;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('التوقيت')
                    ->formatStateUsing(fn ($state) => app(DateTimePresenter::class)->bidi(app(DateTimePresenter::class)->formatDateTime($state)))
                    ->html()
                    ->sortable(),
                TextColumn::make('actor.name')->label('المنفذ')->state(fn (AuditEvent $record): string => $record->actor?->name ?? 'النظام')->searchable(),
                TextColumn::make('event_key')->label('العملية')->badge()->formatStateUsing(fn (string $state): string => self::eventLabel($state)),
                TextColumn::make('subject_id')->label('السجل')->formatStateUsing(fn (int|string $state, AuditEvent $record): string => self::subjectDisplay($record))->searchable(),
                TextColumn::make('before_values')->label('قبل')->state(fn (AuditEvent $record): string => self::formatValues($record->before_values, $record))->wrap()->toggleable(),
                TextColumn::make('after_values')->label('بعد')->state(fn (AuditEvent $record): string => self::formatValues($record->after_values, $record))->wrap()->toggleable(),
                TextColumn::make('reason')->label('السبب')->placeholder('—')->wrap()->searchable()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('event_key')
                    ->label('العملية')
                    ->options(self::eventOptions())
                    ->searchable(),
                SelectFilter::make('actor_user_id')
                    ->label('المنفذ')
                    ->relationship('actor', 'name')
                    ->searchable()
                    ->preload()
                    ->visible(fn (): bool => auth()->user()?->canManageDepartment(static::department()) ?? false),
                Filter::make('created_at')
                    ->label('الفترة الزمنية')
                    ->schema([
                        DatePicker::make('from')->label('من تاريخ'),
                        DatePicker::make('until')->label('إلى تاريخ'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn (Builder $q, string $date): Builder => $q->whereDate('created_at', '>=', $date))
                            ->when($data['until'] ?? null, fn (Builder $q, string $date): Builder => $q->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->recordActions([
                Action::make('viewDetails')
                    ->label('التفاصيل')
                    ->icon('heroicon-o-eye')
                    ->modalHeading('تفاصيل حدث التدقيق')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('إغلاق')
                    ->modalContent(fn (AuditEvent $record) => view('filament.modals.audit-event-details', [
                        'record' => $record,
                        'eventLabel' => self::eventLabel($record->event_key),
                        'subjectDisplay' => self::subjectDisplay($record),
                        'timestampHtml' => app(DateTimePresenter::class)->bidi(app(DateTimePresenter::class)->formatDateTime($record->created_at)),
                        'beforeEntries' => self::formatValueEntries($record->before_values, $record),
                        'afterEntries' => self::formatValueEntries($record->after_values, $record),
                    ])),
            ])
            ->defaultSort('created_at', 'desc');
    }

    private static function eventLabel(string $eventKey): string
    {
        return self::EVENT_LABELS[$eventKey] ?? $eventKey;
    }

    private static function subjectDisplay(AuditEvent $record): string
    {
        $label = self::subjectLabel($record);
        $department = Department::tryFrom((string) $record->department) ?? static::department();

        $code = match (true) {
            str_contains($record->subject_type, 'Request') && ! str_contains($record->subject_type, 'CloseReason') => RecordCode::request($department, $record->subject_id),
            str_contains($record->subject_type, 'Customer') && ! str_contains($record->subject_type, 'CustomerFollowUp') => RecordCode::customer($department, $record->subject_id),
            str_contains($record->subject_type, 'Recommendation') => RecordCode::recommendation($department, $record->subject_id),
            default => null,
        };

        return $code ? "{$label} {$code}" : "{$label} #{$record->subject_id}";
    }

    private static function subjectLabel(AuditEvent $record): string
    {
        return match (true) {
            str_contains($record->subject_type, 'CustomerFollowUp'), str_contains($record->subject_type, 'Aftercare') => 'متابعة العميل',
            str_contains($record->subject_type, 'Broker') => 'وسيط',
            str_contains($record->subject_type, 'Customer') => 'عميل',
            str_contains($record->subject_type, 'Request') && ! str_contains($record->subject_type, 'CloseReason') => 'طلب',
            str_contains($record->subject_type, 'CloseReason') => 'تصنيف إغلاق',
            str_contains($record->subject_type, 'Area') => 'منطقة',
            str_contains($record->subject_type, 'RentalDealRenewal') => 'تجديد إيجار',
            str_contains($record->subject_type, 'Deal') => 'صفقة',
            str_contains($record->subject_type, 'Recommendation') => 'ترشيح',
            str_contains($record->subject_type, 'FieldInspection') => 'فحص الشقة',
            str_contains($record->subject_type, 'Viewing') => 'معاينة',
            str_contains($record->subject_type, 'LeadSource') => 'مصدر وصول',
            str_contains($record->subject_type, 'User') => 'موظف',
            default => 'سجل',
        };
    }

    /** @return array<int, array{label: string, value: string}> */
    private static function formatValueEntries(mixed $values, AuditEvent $record): array
    {
        if (! is_array($values) || $values === []) {
            return [];
        }

        if ($record->subject_type === RentalRequest::class && ($values['service_type'] ?? null) === 'car') {
            unset($values['stage']);
        }

        return collect($values)
            ->map(fn (mixed $value, string $key): array => [
                'label' => self::FIELD_LABELS[$key] ?? $key,
                'value' => self::formatValue($key, $value, $record),
            ])
            ->values()
            ->all();
    }

    private static function formatValues(mixed $values, AuditEvent $record): string
    {
        $entries = self::formatValueEntries($values, $record);
        if ($entries === []) {
            return '—';
        }

        return collect($entries)
            ->map(fn (array $entry): string => "{$entry['label']}: {$entry['value']}")
            ->implode('، ');
    }

    private static function formatValue(string $key, mixed $value, ?AuditEvent $record = null): string
    {
        if ($key === 'type') {
            return match ($value) {
                'awareness' => 'مصدر تعرّف',
                'person_referral' => 'إحالة من شخص',
                'other' => 'أخرى',
                'legacy_contact_method' => 'وسيلة تواصل تاريخية',
                'unclassified_legacy' => 'مصدر قديم غير مصنف',
                default => (string) $value,
            };
        }

        if ($key === 'category') {
            return match ($value) {
                'successful' => 'صفقة ناجحة',
                'unsuccessful' => 'طلب مغلق غير ناجح',
                'legacy_without_request' => 'عميل سابق بدون طلب',
                default => (string) $value,
            };
        }

        if ($key === 'contact_role') {
            return match ($value) {
                'owner' => 'مالك الوحدة',
                'broker' => 'وسيط',
                default => (string) $value,
            };
        }

        if ($record?->event_key === 'viewing.result_recorded' && in_array($key, ['from', 'to'], true)) {
            if (blank($value)) {
                return 'لم تُسجل بعد';
            }

            $rentalResultLabels = [
                'reserved' => 'حجز',
                'unsuitable' => 'غير مناسبة',
                'other_apartment_viewing' => 'يرغب بمعاينة شقة أخرى',
                'rented_same_unit' => 'تم التأجير',
                'awaiting_customer_reply' => 'انتظار الرد',
                'interested' => 'مهتم',
                'not_interested' => 'غير مهتم',
                'second_viewing' => 'يرغب بمعاينة أخرى',
                'negotiating' => 'بدأ التفاوض',
            ];
            $resaleResultLabels = [
                'interested' => 'مهتم',
                'not_interested' => 'غير مهتم',
                'second_viewing' => 'يرغب بمعاينة أخرى',
                'negotiating' => 'بدأ التفاوض',
            ];
            $resultLabels = $record?->department === Department::Rental->value ? $rentalResultLabels : $resaleResultLabels;

            return $resultLabels[$value] ?? (string) $value;
        }

        if ($record?->event_key === 'request.stage_changed' && in_array($key, ['from', 'to'], true)) {
            return self::STAGE_LABELS[(string) $value] ?? (string) $value;
        }

        if ($record?->event_key === 'request.follow_up_changed' && in_array($key, ['from', 'to'], true)) {
            if (blank($value)) {
                return 'غير محدد';
            }

            return self::formatDateTimeScalar((string) $value);
        }

        if ($key === 'rental_term') {
            return match ($value) {
                'daily' => 'يومي',
                'monthly' => 'شهري',
                'half_yearly' => 'نصف سنوي',
                'yearly' => 'سنوي',
                default => (string) $value,
            };
        }

        if ($key === 'payment_schedule') {
            return match ($value) {
                'daily' => 'يومي',
                'monthly' => 'شهري',
                default => (string) $value,
            };
        }

        if ($key === 'renewal_date' && filled($value)) {
            return self::formatDateTimeScalar((string) $value);
        }

        if ($key === 'appointment_status') {
            return match ($value) {
                'pending_schedule' => 'بانتظار تحديد الموعد',
                'scheduled' => 'موعد محدد',
                'completed' => 'تمت المعاينة',
                'postponed' => 'مؤجلة',
                'cancelled' => 'ملغاة',
                default => (string) $value,
            };
        }

        if (in_array($key, ['deal_date', 'car_pickup_date', 'car_return_date'], true) && is_scalar($value)) {
            $presenter = app(DateTimePresenter::class);

            try {
                return $presenter->bidiText($presenter->formatDate((string) $value));
            } catch (\InvalidArgumentException) {
                return (string) $value;
            }
        }

        if (in_array($key, ['next_follow_up_at', 'occurred_at', 'scheduled_at', 'inspected_at', 'closed_at', 'created_at', 'updated_at'], true) && is_scalar($value)) {
            return self::formatDateTimeScalar((string) $value);
        }

        if ($key === 'phones' && is_array($value)) {
            return collect($value)
                ->map(function (mixed $phone): string {
                    $number = (string) data_get($phone, 'phone_e164', '');
                    if ($number === '') {
                        return '';
                    }

                    $label = data_get($phone, 'is_primary') ? 'أساسي' : 'إضافي';
                    $country = data_get($phone, 'phone_country');

                    if (filled($country)) {
                        $label .= ' — '.PhoneCountries::display((string) $country);
                    }

                    return "{$label}: {$number}";
                })
                ->filter()
                ->implode('؛ ');
        }

        if (is_bool($value)) {
            return $value ? 'نعم' : 'لا';
        }

        if (in_array($key, ['status', 'from', 'to'], true)) {
            return match ($value) {
                'pending' => 'بانتظار المدير',
                'approved' => 'تمت الموافقة',
                'rejected' => 'مرفوض',
                'active' => 'نشط',
                'paused' => 'متوقف مؤقتًا',
                'closed' => 'مغلق',
                'proposed' => 'مقترحة',
                'shared' => 'أُرسلت للعميل',
                'selected' => 'اختارها العميل',
                'withdrawn' => 'سُحبت',
                default => (string) $value,
            };
        }
        if (in_array($key, ['stage', 'car_stage'], true)) {
            return self::STAGE_LABELS[(string) $value] ?? (string) $value;
        }
        if ($key === 'service_type') {
            return match ($value) {
                'property' => 'إيجار عقاري',
                'car' => 'تأجير سيارة',
                default => (string) $value,
            };
        }
        if ($key === 'car_driver_option') {
            return match ($value) {
                'with_driver' => 'بسائق',
                'without_driver' => 'بدون سائق',
                default => (string) $value,
            };
        }
        if ($key === 'car_budget_basis') {
            return CarRentalBudgetBasis::tryFrom((string) $value)?->label() ?? (string) $value;
        }
        if ($key === 'outcome') {
            return match ($value) {
                'successful' => 'ناجح', 'unsuccessful' => 'غير ناجح', default => (string) $value
            };
        }
        if ($key === 'department') {
            return match ($value) {
                'rental' => 'الإيجار', 'resale' => 'البيع', default => (string) $value
            };
        }
        if ($key === 'result') {
            return match ($value) {
                'interested' => 'يفكر ويدرس المكان والخدمات',
                'not_interested' => 'محتاج شقة أخرى',
                'second_viewing' => 'معاينة مرة أخرى',
                'negotiating' => 'التفاوض في السعر',
                'cancelled' => 'أُلغيت', default => (string) $value,
            };
        }

        return is_scalar($value) ? (string) $value : (json_encode($value, JSON_UNESCAPED_UNICODE) ?: '');
    }

    private static function formatDateTimeScalar(string $dateTimeValue): string
    {
        $presenter = app(DateTimePresenter::class);

        if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/D', $dateTimeValue) === 1) {
            try {
                $dateTimeValue = new \DateTimeImmutable($dateTimeValue);
            } catch (\Throwable) {
                return $dateTimeValue;
            }
        }

        try {
            return $presenter->bidiText($presenter->formatDateTime($dateTimeValue));
        } catch (\InvalidArgumentException) {
            return (string) $dateTimeValue;
        }
    }
}
