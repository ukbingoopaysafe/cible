<?php

namespace App\Services;

use App\Enums\Department;
use App\Enums\RequestOutcome;
use App\Enums\RequestStatus;
use App\Models\AuditEvent;
use App\Models\RentalDeal;
use App\Models\RentalDealRenewal;
use App\Models\RentalRecommendation;
use App\Models\RentalRequest;
use App\Models\ResaleDeal;
use App\Models\ResaleRequest;
use App\Models\User;
use App\Support\PhoneCountries;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DealService
{
    /** @param array<string, mixed> $data */
    public function createFromRequest(User $actor, Department $department, int $requestId, array $data): Model
    {
        if (! $actor->canWorkInDepartment($department)) {
            throw new AuthorizationException('لا تملك صلاحية الوصول إلى هذا القسم.');
        }

        $requestClass = $department === Department::Rental ? RentalRequest::class : ResaleRequest::class;
        $dealClass = $department === Department::Rental ? RentalDeal::class : ResaleDeal::class;
        $validated = Validator::make($data, [
            'deal_date' => ['required', 'date'],
            'agreed_total_value' => ['required', 'numeric', 'gt:0', 'max:9999999999999.99'],
            'currency' => ['required', Rule::in(['EGP', 'USD'])],
            'unit_code' => ['nullable', 'string', 'max:40', 'regex:/^[0-9]+$/'],
            'unit_type' => ['nullable', 'string', 'max:80'],
            'unit_area' => ['nullable', 'numeric', 'gt:0', 'max:99999999.99'],
            'unit_location' => ['nullable', 'string', 'max:255'],
            'recommendation_id' => [$department === Department::Rental ? 'nullable' : 'prohibited', 'integer'],
            'contact_representative' => ['nullable', 'string', 'max:160'],
            'field_agent_name' => ['nullable', 'string', 'max:160'],
            'notes' => ['nullable', 'string', 'max:10000'],
            'rental_term' => [$department === Department::Rental ? 'required' : 'nullable', Rule::in(['daily', 'monthly', 'half_yearly', 'yearly'])],
            'rental_term_count' => [$department === Department::Rental ? 'required' : 'nullable', 'integer', 'min:1', 'max:120'],
            'payment_schedule' => [$department === Department::Rental ? 'required' : 'nullable', Rule::in(['monthly', 'daily'])],
            'seller_name' => ['nullable', 'string', 'max:160'],
            'seller_phone' => ['nullable', 'string', 'max:40'],
            'seller_phone_country' => ['nullable', Rule::in(array_keys(PhoneCountries::options()))],
            'commissions' => ['nullable', 'array', 'max:20'],
            'commissions.*.payer' => ['required', 'string', 'max:160'],
            'commissions.*.recipient' => ['required', 'string', 'max:160'],
            'commissions.*.calculation_type' => ['required', Rule::in(['amount', 'percentage'])],
            'commissions.*.agreed_value' => ['nullable', 'numeric', 'gt:0', 'max:9999999999999.99'],
            'commissions.*.conditions' => ['nullable', 'string', 'max:5000'],
        ])->after(function ($validator) use ($department, $data): void {
            if ($department === Department::Rental) {
                $expectedSchedule = ($data['rental_term'] ?? null) === 'daily' ? 'daily' : 'monthly';
                if (($data['payment_schedule'] ?? null) !== $expectedSchedule) {
                    $validator->errors()->add('payment_schedule', $expectedSchedule === 'daily'
                        ? 'يجب أن تكون دورية الدفع يومية للإيجار اليومي.'
                        : 'يجب أن تكون دورية الدفع شهرية للإيجار الشهري أو نصف السنوي أو السنوي.');
                }
            }
        })->validate();

        $sellerPhone = null;

        if ($department === Department::Resale && filled($validated['seller_phone'] ?? null)) {
            $sellerPhone = app(CustomerPhoneNormalizer::class)->normalize(
                $validated['seller_phone'],
                $validated['seller_phone_country'] ?? PhoneCountries::DEFAULT,
            );
        }

        return DB::transaction(function () use ($actor, $department, $requestId, $requestClass, $dealClass, $sellerPhone, $validated): Model {
            $request = $requestClass::query()->lockForUpdate()->findOrFail($requestId);
            if ($request instanceof RentalRequest && ! $request->includesPropertyRental()) {
                throw ValidationException::withMessages(['request' => 'لا يمكن إنشاء صفقة عقارية من طلب سيارة فقط.']);
            }
            if ($request->status !== RequestStatus::Closed || $request->outcome !== RequestOutcome::Successful) {
                throw ValidationException::withMessages(['request' => 'لا يمكن إنشاء صفقة إلا من طلب مغلق بنتيجة ناجحة.']);
            }
            if ($dealClass::query()->where('request_id', $requestId)->exists()) {
                throw ValidationException::withMessages(['request' => 'يوجد بالفعل سجل صفقة مرتبط بهذا الطلب.']);
            }

            $recommendation = null;
            if ($department === Department::Rental && filled($validated['recommendation_id'] ?? null)) {
                $recommendation = RentalRecommendation::query()
                    ->where('id', (int) $validated['recommendation_id'])
                    ->where('request_id', $request->id)
                    ->first();

                if (! $recommendation) {
                    throw ValidationException::withMessages(['recommendation_id' => 'الترشيح المحدد لا ينتمي إلى هذا الطلب.']);
                }
            }

            $unitCode = $validated['unit_code'] ?? null;
            if (blank($unitCode) && $recommendation) {
                $candidateCode = $recommendation->listing_code ?: $recommendation->unit_code;
                if (filled($candidateCode) && preg_match('/^[0-9]+$/', (string) $candidateCode)) {
                    $unitCode = (string) $candidateCode;
                }
            }

            $rentalFields = $department === Department::Rental ? [
                'recommendation_id' => $recommendation?->id,
                'rental_term' => $validated['rental_term'] ?? $request->rental_term?->value,
                'rental_term_count' => $validated['rental_term_count'] ?? $request->rental_term_count,
                'payment_schedule' => $validated['payment_schedule'] ?? 'monthly',
            ] : [
                'seller_name' => $validated['seller_name'] ?? null,
                'seller_phone' => $sellerPhone['phone_e164'] ?? null,
                'seller_phone_country' => $sellerPhone['phone_country'] ?? null,
            ];
            $deal = $dealClass::query()->create([
                'request_id' => $request->id,
                'customer_id' => $request->customer_id,
                'broker_id' => $request->broker_id,
                'deal_date' => $validated['deal_date'],
                'agreed_total_value' => $validated['agreed_total_value'],
                'currency' => $validated['currency'],
                'unit_code' => $unitCode,
                'unit_type' => $validated['unit_type'] ?? $recommendation?->unit_type,
                'unit_area' => $validated['unit_area'] ?? $recommendation?->unit_area,
                'unit_location' => $validated['unit_location'] ?? $recommendation?->location_description,
                'contact_representative' => $validated['contact_representative'] ?? null,
                'field_agent_name' => $validated['field_agent_name'] ?? null,
                'notes' => $validated['notes'] ?? null,
                ...$rentalFields,
            ]);

            if ($deal instanceof RentalDeal) {
                $deal->syncEffectiveEndDate();
            }

            foreach ($validated['commissions'] ?? [] as $commission) {
                $deal->commissions()->create($commission);
            }

            app(CustomerFollowUpService::class)->startForDeal($actor, $department, $deal);

            AuditEvent::query()->create([
                'actor_user_id' => $actor->id,
                'department' => $department->value,
                'event_key' => 'deal.created',
                'subject_type' => $deal::class,
                'subject_id' => $deal->id,
                'before_values' => null,
                'after_values' => ['request_id' => $request->id, 'agreed_total_value' => $deal->agreed_total_value, 'currency' => $deal->currency],
                'reason' => null,
                'created_at' => now(),
            ]);

            return $deal;
        });
    }

    /** @param array<string, mixed> $data */
    public function renewRentalDeal(User $actor, int $dealId, array $data): RentalDealRenewal
    {
        if (! $actor->canWorkInDepartment(Department::Rental)) {
            throw new AuthorizationException('لا تملك صلاحية الوصول إلى هذا القسم.');
        }

        $validated = Validator::make($data, [
            'renewal_date' => ['required', 'date'],
            'rental_term' => ['required', Rule::in(['daily', 'monthly', 'half_yearly', 'yearly'])],
            'rental_term_count' => ['required', 'integer', 'min:1', 'max:120'],
            'payment_schedule' => ['required', Rule::in(['monthly', 'daily'])],
            'agreed_total_value' => ['required', 'numeric', 'gt:0', 'max:9999999999999.99'],
            'currency' => ['required', Rule::in(['EGP', 'USD'])],
            'notes' => ['nullable', 'string', 'max:10000'],
        ])->after(function ($validator) use ($data): void {
            $expectedSchedule = ($data['rental_term'] ?? null) === 'daily' ? 'daily' : 'monthly';
            if (($data['payment_schedule'] ?? null) !== $expectedSchedule) {
                $validator->errors()->add('payment_schedule', $expectedSchedule === 'daily'
                    ? 'يجب أن تكون دورية الدفع يومية للإيجار اليومي.'
                    : 'يجب أن تكون دورية الدفع شهرية للإيجار الشهري أو نصف السنوي أو السنوي.');
            }
        })->validate();

        return DB::transaction(function () use ($actor, $dealId, $validated): RentalDealRenewal {
            $deal = RentalDeal::query()->with('request')->lockForUpdate()->findOrFail($dealId);
            $request = $deal->request;

            if (! $request instanceof RentalRequest || ! $request->includesPropertyRental()) {
                throw ValidationException::withMessages(['deal' => 'لا يمكن تجديد إلا صفقة إيجار عقاري.']);
            }

            if ($request->status !== RequestStatus::Closed || $request->outcome !== RequestOutcome::Successful) {
                throw ValidationException::withMessages(['deal' => 'لا يمكن تجديد إلا صفقة مرتبطة بطلب مغلق بنتيجة ناجحة.']);
            }

            if ($deal->deal_date && $validated['renewal_date'] < $deal->deal_date->toDateString()) {
                throw ValidationException::withMessages(['renewal_date' => 'يجب أن يكون تاريخ التجديد في تاريخ الصفقة الأصلية أو بعده.']);
            }

            $renewal = RentalDealRenewal::query()->create([
                'deal_id' => $deal->id,
                'renewal_date' => $validated['renewal_date'],
                'rental_term' => $validated['rental_term'],
                'rental_term_count' => (int) $validated['rental_term_count'],
                'payment_schedule' => $validated['payment_schedule'],
                'agreed_total_value' => $validated['agreed_total_value'],
                'currency' => $validated['currency'],
                'notes' => $validated['notes'] ?? null,
                'created_by' => $actor->id,
            ]);

            $deal->unsetRelation('renewals');
            $deal->syncEffectiveEndDate();

            AuditEvent::query()->create([
                'actor_user_id' => $actor->id,
                'department' => Department::Rental->value,
                'event_key' => 'deal.renewed',
                'subject_type' => RentalDealRenewal::class,
                'subject_id' => $renewal->id,
                'before_values' => null,
                'after_values' => [
                    'deal_id' => $deal->id,
                    'request_id' => $request->id,
                    'renewal_date' => $renewal->renewal_date?->toDateString(),
                    'rental_term' => $renewal->rental_term,
                    'rental_term_count' => $renewal->rental_term_count,
                    'payment_schedule' => $renewal->payment_schedule,
                    'agreed_total_value' => $renewal->agreed_total_value,
                    'currency' => $renewal->currency,
                ],
                'reason' => null,
                'created_at' => now(),
            ]);

            return $renewal;
        });
    }
}
