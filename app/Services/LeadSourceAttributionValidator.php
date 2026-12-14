<?php

namespace App\Services;

use App\Enums\Department;
use App\Enums\LeadSourceType;
use App\Models\RentalLeadSource;
use App\Models\ResaleLeadSource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

final class LeadSourceAttributionValidator
{
    /**
     * @param array<string, mixed> $data
     * @return array{lead_source_id: ?int, lead_source_other: ?string, lead_source_referrer_name: ?string, lead_source_referrer_unknown: bool}
     */
    public function validateForCreate(Department $department, array $data): array
    {
        $sourceClass = $this->sourceClass($department);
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
            $sourceNeedsDetails = $this->needsDetails($leadSource);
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
     * @return array{lead_source_id: ?int, lead_source_other: ?string, lead_source_referrer_name: ?string, lead_source_referrer_unknown: ?bool}
     */
    public function validateForUpdate(Department $department, Model $record, array $data, bool $preserveNullUnknown = false): array
    {
        $sourceClass = $this->sourceClass($department);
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
            array_intersect_key($record->getAttributes(), array_flip($editable)),
            $submitted,
        );

        $sourceChanged = array_key_exists('lead_source_id', $submitted)
            && (string) ($merged['lead_source_id'] ?? '') !== (string) ($record->lead_source_id ?? '');
        $selectedSource = ! empty($merged['lead_source_id'])
            ? $sourceClass::query()->find($merged['lead_source_id'])
            : null;
        $sourceType = $selectedSource?->type;
        $sourceNeedsDetails = $this->needsDetails($selectedSource);

        $nullUnknown = $preserveNullUnknown ? null : false;

        if ($sourceChanged) {
            $merged['lead_source_other'] = $sourceNeedsDetails
                ? ($submitted['lead_source_other'] ?? null)
                : null;
            $merged['lead_source_referrer_name'] = $sourceType === LeadSourceType::PersonReferral
                ? ($submitted['lead_source_referrer_name'] ?? null)
                : null;
            $merged['lead_source_referrer_unknown'] = $sourceType === LeadSourceType::PersonReferral
                ? ($submitted['lead_source_referrer_unknown'] ?? $nullUnknown)
                : $nullUnknown;
        } elseif ($sourceType === LeadSourceType::PersonReferral && $referrerDetailsChanged) {
            $merged['lead_source_referrer_name'] = $submitted['lead_source_referrer_name'] ?? null;
            $merged['lead_source_referrer_unknown'] = $submitted['lead_source_referrer_unknown'] ?? false;
        } elseif ($sourceType !== LeadSourceType::PersonReferral) {
            $merged['lead_source_referrer_name'] = null;
            $merged['lead_source_referrer_unknown'] = $nullUnknown;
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
            $sourceNeedsDetails = $this->needsDetails($source);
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
            'lead_source_referrer_unknown' => $preserveNullUnknown
                ? ($validated['lead_source_referrer_unknown'] ?? null)
                : (bool) ($validated['lead_source_referrer_unknown'] ?? false),
        ];
    }

    /** @return class-string<Model> */
    private function sourceClass(Department $department): string
    {
        return match ($department) {
            Department::Rental => RentalLeadSource::class,
            Department::Resale => ResaleLeadSource::class,
        };
    }

    private function needsDetails(?Model $source): bool
    {
        return $source !== null && ($source->type === LeadSourceType::Other || (bool) $source->requires_details);
    }
}
