<?php

namespace App\Services;

use App\Enums\Department;
use App\Models\AuditEvent;
use App\Models\ContactChangeRequest;
use App\Models\RentalCustomer;
use App\Models\ResaleCustomer;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CustomerService
{
    public function __construct(private readonly ContactPhoneNumberService $contactPhoneNumbers) {}

    public function hasSimilarNames(Department $department, string $name, ?int $ignoreCustomerId = null): bool
    {
        $name = trim($name);

        if ($name === '') {
            return false;
        }

        $customerClass = match ($department) {
            Department::Rental => RentalCustomer::class,
            Department::Resale => ResaleCustomer::class,
        };

        return $this->findSimilarNames($customerClass, $name)
            ->contains(fn (Model $customer): bool => $ignoreCustomerId === null || (int) $customer->getKey() !== $ignoreCustomerId);
    }

    /** @return list<string> */
    public function similarNameLabels(Department $department, string $name, ?int $ignoreCustomerId = null): array
    {
        $name = trim($name);

        if ($name === '') {
            return [];
        }

        $customerClass = match ($department) {
            Department::Rental => RentalCustomer::class,
            Department::Resale => ResaleCustomer::class,
        };

        return $this->findSimilarNames($customerClass, $name)
            ->reject(fn (Model $customer): bool => $ignoreCustomerId !== null && (int) $customer->getKey() === $ignoreCustomerId)
            ->map(fn (Model $customer): string => "#{$customer->getKey()} {$customer->name}")
            ->values()
            ->all();
    }

    /**
     * @param array{name: string, phones?: array, phone?: string|null, phone_country?: string|null, nationality?: string|null} $attributes
     */
    public function create(User $actor, Department $department, array $attributes, bool $reviewedSimilarNames = false): Model
    {
        if (! $actor->canWorkInDepartment($department)) {
            throw new AuthorizationException('لا تملك صلاحية الوصول إلى هذا القسم.');
        }

        $leadSourceData = app(LeadSourceAttributionValidator::class)->validateForCreate($department, $attributes);

        $attributes = Validator::make($attributes, [
            'name' => ['required', 'string', 'max:255'],
            'phones' => ['sometimes', 'array'],
            'phones.*.phone' => ['nullable', 'string', 'max:40'],
            'phones.*.phone_country' => ['nullable', 'string', 'size:2'],
            'phones.*.is_primary' => ['nullable', 'boolean'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:40'],
            'phone_country' => ['nullable', 'string', 'size:2'],
            'nationality' => ['nullable', 'string', 'max:100'],
        ])->validate();
        $attributes['name'] = trim($attributes['name']);
        if ($attributes['name'] === '') {
            throw ValidationException::withMessages(['name' => 'اسم العميل مطلوب.']);
        }

        $customerClass = match ($department) {
            Department::Rental => RentalCustomer::class,
            Department::Resale => ResaleCustomer::class,
        };

        $similarCustomers = $this->findSimilarNames($customerClass, $attributes['name']);
        if ($similarCustomers->isNotEmpty() && ! $reviewedSimilarNames) {
            $labels = $similarCustomers->map(fn (Model $customer): string => "#{$customer->getKey()} {$customer->name}")->implode('، ');
            throw ValidationException::withMessages([
                'name' => "قد يوجد عميل مشابه بهذا الاسم ({$labels}). راجع السجلات ثم أكد المتابعة إذا كان عميلًا مختلفًا.",
            ]);
        }

        $customer = new $customerClass;
        $phones = $this->contactPhoneNumbers->prepareFor($customer, $this->phoneRows($attributes), required: true);
        $customer->name = $attributes['name'];
        $customer->nationality = $attributes['nationality'] ?? null;
        $customer->lead_source_id = $leadSourceData['lead_source_id'];
        $customer->lead_source_other = $leadSourceData['lead_source_other'];
        $customer->lead_source_referrer_name = $leadSourceData['lead_source_referrer_name'];
        $customer->lead_source_referrer_unknown = $leadSourceData['lead_source_referrer_unknown'];

        return DB::transaction(function () use ($customer, $phones, $actor, $department): Model {
            $customer->save();
            $this->contactPhoneNumbers->replaceFor($customer, $phones);
            $this->recordAudit($actor, $department, 'customer.created', $customer, null, $this->auditValues($customer));

            return $customer;
        });
    }

    /**
     * @param array{name: string, phones?: array, phone?: string|null, phone_country?: string|null, nationality?: string|null} $attributes
     */
    public function update(
        User $actor,
        Department $department,
        int $customerId,
        array $attributes,
        bool $reviewedSimilarNames = false,
        ?array $expectedSnapshot = null,
    ): Model|ContactChangeRequest
    {
        if (! $actor->canWorkInDepartment($department)) {
            throw new AuthorizationException('لا تملك صلاحية الوصول إلى هذا القسم.');
        }

        $customerClass = match ($department) {
            Department::Rental => RentalCustomer::class,
            Department::Resale => ResaleCustomer::class,
        };
        $customer = $customerClass::query()->findOrFail($customerId);
        $before = $this->auditValues($customer);
        if (! $actor->is_company_manager && $expectedSnapshot === null) {
            throw ValidationException::withMessages([
                'request' => 'أغلق النموذج وافتحه مجددًا قبل إرسال طلب التعديل.',
            ]);
        }
        if ($expectedSnapshot !== null && $before !== $expectedSnapshot) {
            throw ValidationException::withMessages([
                'request' => 'تغيرت بيانات العميل أثناء تحرير النموذج. أغلقه وافتحه مجددًا لمراجعة أحدث البيانات.',
            ]);
        }
        $leadSourceData = app(LeadSourceAttributionValidator::class)->validateForUpdate($department, $customer, $attributes);

        $attributes = Validator::make($attributes, [
            'name' => ['required', 'string', 'max:255'],
            'phones' => ['sometimes', 'array'],
            'phones.*.phone' => ['nullable', 'string', 'max:40'],
            'phones.*.phone_country' => ['nullable', 'string', 'size:2'],
            'phones.*.is_primary' => ['nullable', 'boolean'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:40'],
            'phone_country' => ['nullable', 'string', 'size:2'],
            'nationality' => ['nullable', 'string', 'max:100'],
        ])->validate();
        $attributes['name'] = trim($attributes['name']);
        if ($attributes['name'] === '') {
            throw ValidationException::withMessages(['name' => 'اسم العميل مطلوب.']);
        }

        $phones = $this->contactPhoneNumbers->prepareFor($customer, $this->phoneRows($attributes), required: true);

        $similarCustomers = $this->findSimilarNames($customerClass, $attributes['name'])
            ->reject(fn (Model $match): bool => (int) $match->getKey() === $customerId);
        if ($similarCustomers->isNotEmpty() && ! $reviewedSimilarNames) {
            $labels = $similarCustomers->map(fn (Model $match): string => "#{$match->getKey()} {$match->name}")->implode('، ');
            throw ValidationException::withMessages([
                'name' => "قد يوجد عميل مشابه بهذا الاسم ({$labels}). راجع السجلات ثم أكد المتابعة إذا كان عميلًا مختلفًا.",
            ]);
        }

        $after = [
            'name' => $attributes['name'],
            'phones' => $this->auditPhoneRows($phones),
            'nationality' => $attributes['nationality'] ?? null,
            ...$leadSourceData,
        ];

        if ($before === $after) {
            if (! $actor->is_company_manager) {
                throw ValidationException::withMessages([
                    'request' => 'لم تتغير بيانات العميل لإرسال طلب تعديل.',
                ]);
            }

            return $customer;
        }

        if (! $actor->is_company_manager) {
            return app(ContactChangeApprovalService::class)->submit(
                $actor,
                $department,
                $customer,
                $expectedSnapshot ?? $before,
                $after,
                $reviewedSimilarNames,
            );
        }

        return DB::transaction(function () use ($customer, $phones, $before, $after, $actor, $department): Model {
            $customer->name = $after['name'];
            $customer->nationality = $after['nationality'];
            $customer->lead_source_id = $after['lead_source_id'];
            $customer->lead_source_other = $after['lead_source_other'];
            $customer->lead_source_referrer_name = $after['lead_source_referrer_name'];
            $customer->lead_source_referrer_unknown = $after['lead_source_referrer_unknown'];
            $customer->save();
            $this->contactPhoneNumbers->replaceFor($customer, $phones);
            $after = $this->auditValues($customer);
            $changedBefore = $changedAfter = [];
            foreach ($after as $key => $value) {
                if (($before[$key] ?? null) !== ($value ?? null)) {
                    $changedBefore[$key] = $before[$key] ?? null;
                    $changedAfter[$key] = $value;
                }
            }
            if ($changedAfter !== []) {
                $this->recordAudit($actor, $department, 'customer.updated', $customer, $changedBefore, $changedAfter);
            }

            return $customer;
        });
    }

    public function archive(User $actor, Department $department, int $customerId): void
    {
        if (! $actor->canManageDepartment($department)) {
            throw new AuthorizationException('أرشفة العملاء متاحة لمدير الشركة داخل القسم فقط.');
        }

        $customerClass = $department === Department::Rental ? RentalCustomer::class : ResaleCustomer::class;

        DB::transaction(function () use ($actor, $department, $customerClass, $customerId): void {
            $customer = $customerClass::withTrashed()->lockForUpdate()->findOrFail($customerId);
            if ($customer->trashed()) {
                return;
            }

            if (app(ContactChangeApprovalService::class)->hasPendingFor($customer)) {
                throw ValidationException::withMessages([
                    'customer' => 'لا يمكن أرشفة العميل قبل حسم طلب تعديل بياناته المعلق.',
                ]);
            }

            if ($customer->requests()->where('status', '!=', 'closed')->exists()) {
                throw ValidationException::withMessages([
                    'customer' => 'أغلق طلبات العميل أو أعد تعيينها قبل أرشفة العميل.',
                ]);
            }

            $before = $this->auditValues($customer);
            $customer->delete();
            $this->recordAudit($actor, $department, 'customer.archived', $customer, $before, [
                'archived' => true,
            ]);
        });
    }

    public function restore(User $actor, Department $department, int $customerId): void
    {
        if (! $actor->canManageDepartment($department)) {
            throw new AuthorizationException('استعادة العملاء متاحة لمدير الشركة داخل القسم فقط.');
        }

        $customerClass = $department === Department::Rental ? RentalCustomer::class : ResaleCustomer::class;

        DB::transaction(function () use ($actor, $department, $customerClass, $customerId): void {
            $customer = $customerClass::withTrashed()->lockForUpdate()->findOrFail($customerId);
            if (! $customer->trashed()) {
                return;
            }

            $customer->restore();
            $this->recordAudit($actor, $department, 'customer.restored', $customer, [
                'archived' => true,
            ], [
                'archived' => false,
            ]);
        });
    }

    /** @return array<string, mixed> */
    public function auditValues(Model $customer): array
    {
        return [
            'name' => $customer->name,
            'phones' => $customer->phoneNumbers()->reorder()->orderBy('sort_order')->orderBy('id')->get()->map(fn (Model $phone): array => [
                'phone_e164' => $phone->phone_e164,
                'phone_country' => $phone->phone_country,
                'is_primary' => (bool) $phone->is_primary,
                'sort_order' => (int) $phone->sort_order,
            ])->all(),
            'nationality' => $customer->nationality,
            'lead_source_id' => $customer->lead_source_id,
            'lead_source_other' => $customer->lead_source_other,
            'lead_source_referrer_name' => $customer->lead_source_referrer_name,
            'lead_source_referrer_unknown' => (bool) $customer->lead_source_referrer_unknown,
        ];
    }

    /** @param list<array{phone_e164: string, phone_country: string, is_primary: bool, sort_order: int, input_key: int|string}> $phones
     *  @return list<array{phone_e164: string, phone_country: string, is_primary: bool, sort_order: int}>
     */
    private function auditPhoneRows(array $phones): array
    {
        return array_map(static fn (array $phone): array => [
            'phone_e164' => $phone['phone_e164'],
            'phone_country' => $phone['phone_country'],
            'is_primary' => $phone['is_primary'],
            'sort_order' => $phone['sort_order'],
        ], $phones);
    }

    /** @param array<string, mixed> $attributes
     *  @return array<int|string, array{phone?: string|null, phone_country?: string|null, is_primary?: bool|string|int|null}>
     */
    private function phoneRows(array $attributes): array
    {
        if (array_key_exists('phones', $attributes)) {
            return is_array($attributes['phones']) ? $attributes['phones'] : [];
        }

        return [[
            'phone' => $attributes['phone'] ?? null,
            'phone_country' => $attributes['phone_country'] ?? 'EG',
            'is_primary' => true,
        ]];
    }

    /** @param array<string, mixed>|null $before @param array<string, mixed> $after */
    private function recordAudit(User $actor, Department $department, string $event, Model $customer, ?array $before, array $after): void
    {
        AuditEvent::query()->create([
            'actor_user_id' => $actor->id,
            'department' => $department->value,
            'event_key' => $event,
            'subject_type' => $customer::class,
            'subject_id' => $customer->getKey(),
            'before_values' => $this->redactAuditSnapshot($before),
            'after_values' => $this->redactAuditSnapshot($after),
            'reason' => null,
            'created_at' => now(),
        ]);
    }

    /** @param array<string, mixed>|null $values @return array<string, mixed>|null */
    private function redactAuditSnapshot(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        foreach (['lead_source_other', 'lead_source_referrer_name'] as $field) {
            if (array_key_exists($field, $values) && filled($values[$field])) {
                $values[$field] = '[تغير النص؛ المحتوى محفوظ في سجل العميل]';
            }
        }

        return $values;
    }

    /**
     * @param array<string, mixed> $data
     * @return array{lead_source_id: ?int, lead_source_other: ?string, lead_source_referrer_name: ?string, lead_source_referrer_unknown: bool}
     */
    private function validateLeadSourceForCreate(Department $department, array $data): array
    {
        $sourceClass = $department === Department::Rental ? RentalLeadSource::class : ResaleLeadSource::class;
        $sourceTable = $sourceClass::query()->getModel()->getTable();

        if (isset($data['lead_source_referrer_name']) && is_string($data['lead_source_referrer_name'])) {
            $data['lead_source_referrer_name'] = trim($data['lead_source_referrer_name']);
        }

        $validator = Validator::make($data, [
            'lead_source_id' => ['nullable', 'integer', Rule::exists($sourceTable, 'id')],
            'lead_source_other' => ['nullable', 'string', 'max:255'],
            'lead_source_referrer_name' => ['nullable', 'string', 'max:255'],
            'lead_source_referrer_unknown' => ['nullable', 'boolean'],
        ]);

        $validator->after(function ($validator) use ($sourceClass, $data): void {
            $leadSourceId = $data['lead_source_id'] ?? null;
            $leadSource = $leadSourceId ? $sourceClass::query()->find($leadSourceId) : null;
            if ($leadSourceId && (! $leadSource?->is_active || ! $leadSource->type->isSelectableForNewRequests())) {
                $validator->errors()->add('lead_source_id', 'مصدر الوصول غير متاح للاستخدام.');
            }
            $sourceNeedsDetails = $this->leadSourceNeedsDetails($leadSource);
            if ($sourceNeedsDetails && empty($data['lead_source_other'])) {
                $message = $leadSource?->type === LeadSourceType::Other
                    ? 'اكتب مصدر الوصول عند اختيار «أخرى».'
                    : 'اكتب اسم المنصة أو تفاصيل مصدر الوصول.';
                $validator->errors()->add('lead_source_other', $message);
            }
            if (! $sourceNeedsDetails && ! empty($data['lead_source_other'])) {
                $validator->errors()->add('lead_source_other', 'تُستخدم هذه التفاصيل فقط مع المصادر التي تتطلب توضيحًا.');
            }
            if ($leadSource?->type === LeadSourceType::PersonReferral) {
                $hasName = filled($data['lead_source_referrer_name'] ?? null);
                $isUnknown = in_array($data['lead_source_referrer_unknown'] ?? false, [true, 1, '1'], true);
                if (! $hasName && ! $isUnknown) {
                    $validator->errors()->add('lead_source_referrer_name', 'أدخل اسم الشخص المُحيل أو اختر «الاسم غير معروف».');
                } elseif ($hasName && $isUnknown) {
                    $validator->errors()->add('lead_source_referrer_name', 'اختر اسم الشخص المُحيل أو «الاسم غير معروف» فقط.');
                }
            } elseif (filled($data['lead_source_referrer_name'] ?? null)
                || in_array($data['lead_source_referrer_unknown'] ?? false, [true, 1, '1'], true)) {
                $validator->errors()->add('lead_source_referrer_name', 'تُسجل بيانات الشخص المُحيل مع مصادر الإحالة من شخص فقط.');
            }
        });

        $validated = $validator->validate();

        return [
            'lead_source_id' => isset($validated['lead_source_id']) ? (int) $validated['lead_source_id'] : null,
            'lead_source_other' => $validated['lead_source_other'] ?? null,
            'lead_source_referrer_name' => $validated['lead_source_referrer_name'] ?? null,
            'lead_source_referrer_unknown' => (bool) ($validated['lead_source_referrer_unknown'] ?? false),
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return array{lead_source_id: ?int, lead_source_other: ?string, lead_source_referrer_name: ?string, lead_source_referrer_unknown: bool}
     */
    private function validateLeadSourceForUpdate(Department $department, Model $customer, array $data): array
    {
        $sourceClass = $department === Department::Rental ? RentalLeadSource::class : ResaleLeadSource::class;
        $sourceTable = $sourceClass::query()->getModel()->getTable();
        $editable = ['lead_source_id', 'lead_source_other', 'lead_source_referrer_name', 'lead_source_referrer_unknown'];

        $referrerDetailsTouched = (bool) ($data['lead_source_referrer_details_touched'] ?? false);
        $leadSourceDetailsTouched = (bool) ($data['lead_source_details_touched'] ?? false);
        if (isset($data['lead_source_referrer_name']) && is_string($data['lead_source_referrer_name'])) {
            $data['lead_source_referrer_name'] = trim($data['lead_source_referrer_name']);
        }
        $submitted = array_intersect_key($data, array_flip($editable));
        $referrerFieldsSubmitted = array_key_exists('lead_source_referrer_name', $submitted)
            || array_key_exists('lead_source_referrer_unknown', $submitted);
        $referrerDetailsChanged = $referrerDetailsTouched || $referrerFieldsSubmitted;
        $leadSourceDetailsChanged = $leadSourceDetailsTouched || array_key_exists('lead_source_other', $submitted);
        $merged = array_replace(
            array_intersect_key($customer->getAttributes(), array_flip($editable)),
            $submitted,
        );

        $sourceChanged = array_key_exists('lead_source_id', $submitted)
            && (string) ($merged['lead_source_id'] ?? '') !== (string) ($customer->lead_source_id ?? '');
        $selectedSource = ! empty($merged['lead_source_id'])
            ? $sourceClass::query()->find($merged['lead_source_id'])
            : null;
        $sourceType = $selectedSource?->type;
        $sourceNeedsDetails = $this->leadSourceNeedsDetails($selectedSource);

        if ($sourceChanged) {
            $merged['lead_source_other'] = $sourceNeedsDetails
                ? ($submitted['lead_source_other'] ?? null)
                : null;
            $merged['lead_source_referrer_name'] = $sourceType === LeadSourceType::PersonReferral
                ? ($submitted['lead_source_referrer_name'] ?? null)
                : null;
            $merged['lead_source_referrer_unknown'] = $sourceType === LeadSourceType::PersonReferral
                ? ($submitted['lead_source_referrer_unknown'] ?? false)
                : false;
        } elseif ($sourceType === LeadSourceType::PersonReferral && $referrerDetailsChanged) {
            $merged['lead_source_referrer_name'] = $submitted['lead_source_referrer_name'] ?? null;
            $merged['lead_source_referrer_unknown'] = $submitted['lead_source_referrer_unknown'] ?? false;
        } elseif ($sourceType !== LeadSourceType::PersonReferral) {
            $merged['lead_source_referrer_name'] = null;
            $merged['lead_source_referrer_unknown'] = false;
        }

        if (! $sourceNeedsDetails) {
            $merged['lead_source_other'] = null;
        }

        $validator = Validator::make($merged, [
            'lead_source_id' => ['nullable', 'integer', Rule::exists($sourceTable, 'id')],
            'lead_source_other' => ['nullable', 'string', 'max:255'],
            'lead_source_referrer_name' => ['nullable', 'string', 'max:255'],
            'lead_source_referrer_unknown' => ['nullable', 'boolean'],
        ]);

        $validator->after(function ($validator) use ($sourceClass, $merged, $submitted, $sourceChanged, $leadSourceDetailsChanged, $referrerDetailsChanged): void {
            $sourceId = $merged['lead_source_id'] ?? null;
            $source = $sourceId ? $sourceClass::query()->find($sourceId) : null;
            if ($sourceId && (! $source
                || ($sourceChanged && (! $source->is_active || ! $source->type->isSelectableForNewRequests())))) {
                $validator->errors()->add('lead_source_id', 'مصدر الوصول غير متاح للاستخدام.');
            }
            $sourceNeedsDetails = $this->leadSourceNeedsDetails($source);
            $detailsRequiredNow = $source?->type === LeadSourceType::Other
                || ($source?->requires_details && ($sourceChanged || $leadSourceDetailsChanged));
            if ($detailsRequiredNow && empty($merged['lead_source_other'])) {
                $message = $source?->type === LeadSourceType::Other
                    ? 'اكتب مصدر الوصول عند اختيار «أخرى».'
                    : 'اكتب اسم المنصة أو تفاصيل مصدر الوصول.';
                $validator->errors()->add('lead_source_other', $message);
            }
            if (! $sourceNeedsDetails && ! empty($merged['lead_source_other'])) {
                $validator->errors()->add('lead_source_other', 'تُستخدم هذه التفاصيل فقط مع المصادر التي تتطلب توضيحًا.');
            }
            $validateReferrerDetails = $source?->type === LeadSourceType::PersonReferral
                && ($sourceChanged || $referrerDetailsChanged);
            if ($validateReferrerDetails) {
                $hasName = filled($merged['lead_source_referrer_name'] ?? null);
                $isUnknown = in_array($merged['lead_source_referrer_unknown'] ?? false, [true, 1, '1'], true);
                if (! $hasName && ! $isUnknown) {
                    $validator->errors()->add('lead_source_referrer_name', 'أدخل اسم الشخص المُحيل أو اختر «الاسم غير معروف».');
                } elseif ($hasName && $isUnknown) {
                    $validator->errors()->add('lead_source_referrer_name', 'اختر اسم الشخص المُحيل أو «الاسم غير معروف» فقط.');
                }
            } elseif ($source?->type !== LeadSourceType::PersonReferral
                && (filled($submitted['lead_source_referrer_name'] ?? null) || in_array($submitted['lead_source_referrer_unknown'] ?? false, [true, 1, '1'], true))) {
                $validator->errors()->add('lead_source_referrer_name', 'تُسجل بيانات الشخص المُحيل مع مصادر الإحالة من شخص فقط.');
            }
        });

        $validated = $validator->validate();

        return [
            'lead_source_id' => isset($validated['lead_source_id']) ? (int) $validated['lead_source_id'] : null,
            'lead_source_other' => $validated['lead_source_other'] ?? null,
            'lead_source_referrer_name' => $validated['lead_source_referrer_name'] ?? null,
            'lead_source_referrer_unknown' => (bool) ($validated['lead_source_referrer_unknown'] ?? false),
        ];
    }

    private function leadSourceNeedsDetails(?Model $source): bool
    {
        return $source !== null && ($source->type === LeadSourceType::Other || (bool) $source->requires_details);
    }

    /** @param class-string<Model> $customerClass */
    private function findSimilarNames(string $customerClass, string $name): \Illuminate\Database\Eloquent\Collection
    {
        $normalized = $this->normalizeName($name);
        $matches = [];

        foreach ($customerClass::query()->get(['id', 'name']) as $customer) {
            similar_text($normalized, $this->normalizeName($customer->name), $similarity);
            if ($normalized === $this->normalizeName($customer->name) || $similarity >= 88) {
                $matches[] = $customer;
            }
        }

        return new \Illuminate\Database\Eloquent\Collection($matches);
    }

    private function normalizeName(string $name): string
    {
        $name = mb_strtolower(trim($name), 'UTF-8');
        $name = strtr($name, ['أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا', 'ة' => 'ه', 'ى' => 'ي']);
        $name = preg_replace('/[\p{Z}\s]+/u', ' ', $name) ?? $name;

        return trim($name);
    }
}
