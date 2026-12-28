<?php

namespace App\Services;

use App\Enums\ContactParty;
use App\Enums\Department;
use App\Enums\ViewingAppointmentStatus;
use App\Models\AuditEvent;
use App\Models\RentalFieldInspection;
use App\Models\RentalRecommendation;
use App\Models\RentalRequest;
use App\Models\RentalViewing;
use App\Models\ResaleFieldInspection;
use App\Models\ResaleRecommendation;
use App\Models\ResaleRequest;
use App\Models\ResaleViewing;
use App\Models\User;
use App\Support\PhoneCountries;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RecommendationService
{
    public function createRecommendation(User $actor, Department $department, int $requestId, array $data): Model
    {
        $this->authorize($actor, $department);
        $validated = $this->validateRecommendationData($data);

        return DB::transaction(function () use ($actor, $department, $requestId, $validated): Model {
            $request = $this->requestClass($department)::query()->lockForUpdate()->findOrFail($requestId);
            $this->ensureOpen($request);
            $this->assertNoDuplicateCodes($department, (int) $request->getKey(), $validated);

            $recommendation = $this->recommendationClass($department)::query()->create([
                ...$validated,
                'request_id' => $request->id,
                'status' => 'proposed',
                'created_by' => $actor->id,
            ]);
            $auditEvent = $this->audit($actor, $department, 'recommendation.created', $recommendation, ['request_id' => $request->id, 'status' => 'proposed']);
            app(WorkflowNotificationService::class)->notifyRequestAction($request, $actor, 'إضافة ترشيح وحدة', $auditEvent);

            return $recommendation;
        });
    }

    public function updateRecommendation(User $actor, Department $department, int $recommendationId, array $data): Model
    {
        $this->authorize($actor, $department);
        $validated = $this->validateRecommendationData($data);

        return DB::transaction(function () use ($actor, $department, $recommendationId, $validated): Model {
            $recommendation = $this->recommendationClass($department)::query()->lockForUpdate()->findOrFail($recommendationId);
            $request = $this->requestClass($department)::query()->lockForUpdate()->findOrFail($recommendation->request_id);
            $this->ensureOpen($request);
            $this->assertNoDuplicateCodes($department, (int) $request->getKey(), $validated, (int) $recommendation->getKey());

            $before = [];
            $after = [];
            foreach (['unit_code', 'listing_code', 'unit_type', 'unit_area', 'location_description', 'asking_price', 'currency', 'notes'] as $field) {
                if (! array_key_exists($field, $validated)) {
                    continue;
                }

                $current = $recommendation->getAttribute($field);
                $incoming = $validated[$field] ?? null;

                if (in_array($field, ['unit_area', 'asking_price'], true)) {
                    $currentNorm = $current !== null ? number_format((float) $current, 2, '.', '') : null;
                    $incomingNorm = $incoming !== null ? number_format((float) $incoming, 2, '.', '') : null;
                } else {
                    $currentNorm = $current !== null ? (string) $current : null;
                    $incomingNorm = $incoming !== null ? (string) $incoming : null;
                }

                if ($currentNorm !== $incomingNorm) {
                    $before[$field] = $currentNorm;
                    $after[$field] = $incomingNorm;
                }
            }

            if ($after === []) {
                return $recommendation;
            }

            $recommendation->update($validated);
            $auditEvent = $this->audit($actor, $department, 'recommendation.updated', $recommendation, $after, $before);
            app(WorkflowNotificationService::class)->notifyRequestAction($request, $actor, 'تعديل بيانات ترشيح', $auditEvent);

            return $recommendation->refresh();
        });
    }

    public function updateRecommendationStatus(User $actor, Department $department, int $recommendationId, string $status): Model
    {
        $this->authorize($actor, $department);
        Validator::make(['status' => $status], ['status' => ['required', Rule::in(['proposed', 'shared', 'selected', 'rejected', 'withdrawn'])]])->validate();

        return DB::transaction(function () use ($actor, $department, $recommendationId, $status): Model {
            $recommendation = $this->recommendationClass($department)::query()->lockForUpdate()->findOrFail($recommendationId);
            $request = $this->requestClass($department)::query()->lockForUpdate()->findOrFail($recommendation->request_id);
            $this->ensureOpen($request);
            $before = $recommendation->status;
            if ($before === $status) {
                return $recommendation;
            }

            $recommendation->update(['status' => $status]);
            $auditEvent = $this->audit($actor, $department, 'recommendation.status_changed', $recommendation, ['from' => $before, 'to' => $status]);
            app(WorkflowNotificationService::class)->notifyRequestAction($request, $actor, 'تحديث حالة ترشيح', $auditEvent);

            return $recommendation;
        });
    }

    public function recordInspection(User $actor, Department $department, ?int $recommendationId, array $data, ?int $requestId = null): Model
    {
        $this->authorize($actor, $department);

        if (array_key_exists('observed_defects', $data)) {
            throw ValidationException::withMessages([
                'observed_defects' => 'لم يعد تسجيل العيوب متاحًا في الفحص الجديد. استخدم ملاحظات الفحص.',
            ]);
        }

        $brokerTable = $department->value.'_brokers';
        $validated = Validator::make($data, [
            'field_representative_name' => ['required', 'string', 'max:160'],
            'inspected_at' => ['required', 'date', 'before_or_equal:now'],
            'photo_match' => ['required', Rule::in(['matches', 'partly_matches', 'does_not_match'])],
            'contact_role' => ['required', 'string', 'max:16', Rule::in(['owner', 'broker'])],
            'contact_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'phone_country' => ['required', 'string', Rule::in(array_keys(PhoneCountries::options()))],
            'link_request_broker' => ['sometimes', 'boolean'],
            'shown_request_broker_id' => [
                'required_if:link_request_broker,1,true',
                'nullable',
                'integer',
                Rule::exists($brokerTable, 'id'),
            ],
            'notes' => ['nullable', 'string', 'max:10000'],
        ])->validate();

        $contactName = trim($validated['contact_name']);
        if ($contactName === '') {
            throw ValidationException::withMessages(['contact_name' => 'اسم جهة التواصل مطلوب.']);
        }

        $normalizedPhone = app(CustomerPhoneNormalizer::class)->normalize($validated['phone'], $validated['phone_country']);
        $linkRequestBroker = (bool) ($validated['link_request_broker'] ?? false);

        return DB::transaction(function () use ($actor, $department, $recommendationId, $requestId, $validated, $contactName, $normalizedPhone, $linkRequestBroker): Model {
            $recommendation = null;
            if ($recommendationId !== null) {
                $recommendation = $this->recommendationClass($department)::query()
                    ->lockForUpdate()
                    ->findOrFail($recommendationId);
                $requestId = (int) $recommendation->request_id;
            }

            if ($requestId === null) {
                throw ValidationException::withMessages(['request_id' => 'تعذر تحديد الطلب المرتبط بالفحص.']);
            }

            $request = $this->requestClass($department)::query()
                ->lockForUpdate()
                ->findOrFail($requestId);
            $this->ensureOpen($request);

            if ($recommendation && ! in_array($recommendation->status, ['shared', 'selected'], true)) {
                throw ValidationException::withMessages(['recommendation_id' => 'حدّث حالة الترشيح إلى أُرسلت للعميل أو اختارها العميل قبل تسجيل الفحص.']);
            }

            $linkedBrokerId = null;
            if ($linkRequestBroker) {
                if ($validated['contact_role'] !== 'broker') {
                    throw ValidationException::withMessages(['link_request_broker' => 'لا يمكن ربط جهة تواصل مالك بوسيط الطلب.']);
                }

                if (! $request->broker_id) {
                    throw ValidationException::withMessages(['link_request_broker' => 'لا يوجد وسيط مرتبط بهذا الطلب.']);
                }

                if ((int) $request->broker_id !== (int) $validated['shown_request_broker_id']) {
                    throw ValidationException::withMessages(['link_request_broker' => 'تغير وسيط الطلب. راجع بيانات الوسيط وأكد الربط مرة أخرى.']);
                }

                $linkedBrokerId = (int) $request->broker_id;
            }

            $inspection = $this->inspectionClass($department)::query()->create([
                'request_id' => $request->id,
                'recommendation_id' => $recommendation?->id,
                'recorded_by' => $actor->id,
                'field_representative_name' => $validated['field_representative_name'],
                'inspected_at' => $validated['inspected_at'],
                'photo_match' => $validated['photo_match'],
                'contact_role' => $validated['contact_role'],
                'contact_name' => $contactName,
                'contact_phone_e164' => $normalizedPhone['phone_e164'],
                'contact_phone_country' => $normalizedPhone['phone_country'],
                'linked_broker_id' => $linkedBrokerId,
                'notes' => $validated['notes'] ?? null,
            ]);

            $auditEvent = $this->audit($actor, $department, 'field_inspection.recorded', $inspection, [
                'contact_role' => $validated['contact_role'],
                'broker_link_confirmed' => $linkRequestBroker,
                'linked_broker_id' => $linkedBrokerId,
            ]);
            app(WorkflowNotificationService::class)->notifyRequestAction($request, $actor, 'تسجيل فحص الشقة', $auditEvent);

            return $inspection;
        });
    }

    public function scheduleViewing(User $actor, Department $department, int $requestId, array $data): Model
    {
        $this->authorize($actor, $department);
        $request = $this->requestClass($department)::query()->findOrFail($requestId);
        $this->ensureOpen($request);
        $recommendationTable = $department->value.'_recommendations';
        $validated = Validator::make($data, [
            'recommendation_id' => ['nullable', 'integer', Rule::exists($recommendationTable, 'id')],
            'scheduled_at' => ['nullable', 'date', 'after:now'],
            'field_representative_name' => ['nullable', 'string', 'max:160'],
        ], [
            'scheduled_at.after' => 'يجب أن يكون موعد المعاينة بعد الوقت الحالي.',
        ])->validate();
        if (! empty($validated['recommendation_id'])) {
            $recommendation = $this->recommendationClass($department)::query()->whereKey($validated['recommendation_id'])->where('request_id', $request->id)->first();
            if (! $recommendation) {
                throw ValidationException::withMessages(['recommendation_id' => 'الترشيح المختار لا يخص هذا الطلب.']);
            }
        }

        return DB::transaction(function () use ($actor, $department, $requestId, $validated): Model {
            $request = $this->requestClass($department)::query()->lockForUpdate()->findOrFail($requestId);
            $this->ensureOpen($request);

            $viewing = $this->viewingClass($department)::query()->create([
                ...$validated,
                'appointment_status' => filled($validated['scheduled_at'] ?? null)
                    ? ViewingAppointmentStatus::Scheduled
                    : ViewingAppointmentStatus::PendingSchedule,
                'request_id' => $request->id,
                'recorded_by' => $actor->id,
            ]);
            $auditEvent = $this->audit($actor, $department, 'viewing.attempt_created', $viewing, [
                'request_id' => $request->id,
                'recommendation_id' => $viewing->recommendation_id,
                'appointment_status' => $viewing->appointment_status->value,
            ]);
            app(WorkflowNotificationService::class)->notifyViewing($request, $viewing, 'created', $auditEvent);

            return $viewing;
        });
    }

    public function setViewingSchedule(User $actor, Department $department, int $viewingId, ?string $scheduledAt): Model
    {
        $this->authorize($actor, $department);
        $validated = Validator::make(['scheduled_at' => $scheduledAt], [
            'scheduled_at' => ['required', 'date', 'after:now'],
        ], [
            'scheduled_at.after' => 'يجب أن يكون موعد المعاينة بعد الوقت الحالي.',
        ])->validate();

        return DB::transaction(function () use ($actor, $department, $viewingId, $validated): Model {
            $viewing = $this->viewingClass($department)::query()->lockForUpdate()->findOrFail($viewingId);
            $request = $this->requestClass($department)::query()->lockForUpdate()->findOrFail($viewing->request_id);
            $this->ensureOpen($request);
            if (! in_array($viewing->appointment_status, [ViewingAppointmentStatus::PendingSchedule, ViewingAppointmentStatus::Scheduled], true)) {
                throw ValidationException::withMessages(['viewing_id' => 'لا يمكن تغيير موعد هذه المحاولة بعد إتمامها أو إلغائها أو تأجيلها.']);
            }

            $viewing->scheduled_at = $validated['scheduled_at'];
            $viewing->appointment_status = ViewingAppointmentStatus::Scheduled;
            $viewing->save();
            $auditEvent = $this->audit($actor, $department, 'viewing.scheduled', $viewing, ['scheduled_at' => $viewing->scheduled_at->toISOString()]);
            app(WorkflowNotificationService::class)->notifyViewing($request, $viewing, 'scheduled', $auditEvent);

            return $viewing;
        });
    }

    public function completeViewing(User $actor, Department $department, int $viewingId): Model
    {
        $this->authorize($actor, $department);

        return DB::transaction(function () use ($actor, $department, $viewingId): Model {
            $viewing = $this->viewingClass($department)::query()->lockForUpdate()->findOrFail($viewingId);
            $request = $this->requestClass($department)::query()->lockForUpdate()->findOrFail($viewing->request_id);
            $this->ensureOpen($request);
            if ($viewing->appointment_status !== ViewingAppointmentStatus::Scheduled || ! $viewing->scheduled_at) {
                throw ValidationException::withMessages(['viewing_id' => 'لا يمكن إتمام المعاينة قبل تحديد موعدها.']);
            }

            $viewing->appointment_status = ViewingAppointmentStatus::Completed;
            $viewing->save();
            $this->audit($actor, $department, 'viewing.completed', $viewing, ['appointment_status' => ViewingAppointmentStatus::Completed->value]);

            return $viewing;
        });
    }

    public function postponeViewing(User $actor, Department $department, int $viewingId, array $data = []): Model
    {
        $this->authorize($actor, $department);
        $validated = Validator::make($data, [
            'scheduled_at' => ['nullable', 'date', 'after:now'],
            'field_representative_name' => ['nullable', 'string', 'max:160'],
        ], [
            'scheduled_at.after' => 'يجب أن يكون موعد المعاينة بعد الوقت الحالي.',
        ])->validate();

        return DB::transaction(function () use ($actor, $department, $viewingId, $validated): Model {
            $viewing = $this->viewingClass($department)::query()->lockForUpdate()->findOrFail($viewingId);
            $request = $this->requestClass($department)::query()->lockForUpdate()->findOrFail($viewing->request_id);
            $this->ensureOpen($request);
            if (! in_array($viewing->appointment_status, [ViewingAppointmentStatus::PendingSchedule, ViewingAppointmentStatus::Scheduled], true)) {
                throw ValidationException::withMessages(['viewing_id' => 'لا يمكن تأجيل محاولة أُغلقت بالفعل.']);
            }

            $viewing->appointment_status = ViewingAppointmentStatus::Postponed;
            $viewing->result = null;
            $viewing->customer_feedback = null;
            $viewing->rejection_reason = null;
            $viewing->save();
            $this->audit($actor, $department, 'viewing.postponed', $viewing, ['appointment_status' => ViewingAppointmentStatus::Postponed->value]);

            $replacement = $this->viewingClass($department)::query()->create([
                'request_id' => $viewing->request_id,
                'recommendation_id' => $viewing->recommendation_id,
                'scheduled_at' => $validated['scheduled_at'] ?? null,
                'appointment_status' => filled($validated['scheduled_at'] ?? null)
                    ? ViewingAppointmentStatus::Scheduled
                    : ViewingAppointmentStatus::PendingSchedule,
                'rescheduled_from_id' => $viewing->id,
                'field_representative_name' => $validated['field_representative_name'] ?? $viewing->field_representative_name,
                'recorded_by' => $actor->id,
            ]);
            $auditEvent = $this->audit($actor, $department, 'viewing.attempt_created', $replacement, [
                'request_id' => $viewing->request_id,
                'rescheduled_from_id' => $viewing->id,
                'appointment_status' => $replacement->appointment_status->value,
            ]);
            app(WorkflowNotificationService::class)->notifyViewing($request, $replacement, 'rescheduled', $auditEvent);

            return $replacement;
        });
    }

    public function cancelViewing(User $actor, Department $department, int $viewingId, ?string $cancellationReason = null): Model
    {
        $this->authorize($actor, $department);

        $validated = Validator::make([
            'cancellation_reason' => $cancellationReason,
        ], [
            'cancellation_reason' => ['nullable', 'string', 'max:10000'],
        ])->validate();

        return DB::transaction(function () use ($actor, $department, $viewingId, $validated): Model {
            $viewing = $this->viewingClass($department)::query()->lockForUpdate()->findOrFail($viewingId);
            $request = $this->requestClass($department)::query()->lockForUpdate()->findOrFail($viewing->request_id);
            $this->ensureOpen($request);
            if (! in_array($viewing->appointment_status, [ViewingAppointmentStatus::PendingSchedule, ViewingAppointmentStatus::Scheduled], true)) {
                throw ValidationException::withMessages(['viewing_id' => 'لا يمكن إلغاء محاولة أُغلقت بالفعل.']);
            }

            $viewing->appointment_status = ViewingAppointmentStatus::Cancelled;
            $viewing->result = null;
            $viewing->customer_feedback = null;
            $viewing->rejection_reason = null;
            $viewing->cancellation_reason = filled($validated['cancellation_reason'] ?? null) ? trim((string) $validated['cancellation_reason']) : null;
            $viewing->save();
            $auditEvent = $this->audit($actor, $department, 'viewing.cancelled', $viewing, [
                'appointment_status' => ViewingAppointmentStatus::Cancelled->value,
                'has_cancellation_reason' => filled($viewing->cancellation_reason),
            ]);
            app(WorkflowNotificationService::class)->notifyViewing($request, $viewing, 'cancelled', $auditEvent);

            return $viewing;
        });
    }

    public function recordViewingResult(User $actor, Department $department, int $viewingId, array $data): Model
    {
        $this->authorize($actor, $department);
        $rentalResultOptions = ['reserved', 'unsuitable', 'other_apartment_viewing', 'rented_same_unit', 'awaiting_customer_reply'];
        $resaleResultOptions = ['interested', 'not_interested', 'second_viewing', 'negotiating'];
        $reasonRequiredResult = $department === Department::Rental ? 'unsuitable' : 'not_interested';

        return DB::transaction(function () use ($actor, $department, $viewingId, $data, $rentalResultOptions, $resaleResultOptions, $reasonRequiredResult): Model {
            $viewing = $this->viewingClass($department)::query()->lockForUpdate()->findOrFail($viewingId);
            $request = $this->requestClass($department)::query()->lockForUpdate()->findOrFail($viewing->request_id);
            $this->ensureOpen($request);
            if (in_array($viewing->appointment_status, [ViewingAppointmentStatus::PendingSchedule, ViewingAppointmentStatus::Postponed, ViewingAppointmentStatus::Cancelled], true) || ! $viewing->scheduled_at) {
                throw ValidationException::withMessages(['viewing_id' => 'لا يمكن تسجيل نتيجة لمعاينة قبل تحديد موعدها أو بعد تأجيلها أو إلغائها.']);
            }

            $validated = Validator::make($data, [
                'result' => ['required', Rule::in($department === Department::Rental ? $rentalResultOptions : $resaleResultOptions)],
                'customer_feedback' => ['nullable', 'string', 'max:10000'],
                'rejection_reason' => ['nullable', "required_if:result,{$reasonRequiredResult}", 'string', 'max:10000'],
            ])->validate();

            if ($validated['result'] !== $reasonRequiredResult) {
                $validated['rejection_reason'] = null;
            }

            if ($department === Department::Rental && in_array($validated['result'], ['reserved', 'rented_same_unit'], true)) {
                $hasKnownCustomerOrBroker = filled($request->customer_id)
                    || ($request->contact_party === ContactParty::Broker && filled($request->broker_id));

                if (! $hasKnownCustomerOrBroker) {
                    throw ValidationException::withMessages(['result' => 'اربط الطلب بعميل معروف أو بوسيط معروف قبل تسجيل «حجز» أو «تم التأجير».']);
                }

                $hasUnitForRequest = filled($viewing->recommendation_id)
                    && $this->recommendationClass($department)::query()
                        ->whereKey($viewing->recommendation_id)
                        ->where('request_id', $viewing->request_id)
                        ->exists();

                if (! $hasUnitForRequest) {
                    throw ValidationException::withMessages(['viewing_id' => 'اربط المعاينة بوحدة مرشحة تخص هذا الطلب قبل تسجيل «حجز» أو «تم التأجير».']);
                }
            }

            $before = ['result' => $viewing->result];
            if ($viewing->appointment_status !== ViewingAppointmentStatus::Completed) {
                $validated['appointment_status'] = ViewingAppointmentStatus::Completed;
            }
            $viewing->update($validated);
            $auditEvent = $this->audit($actor, $department, 'viewing.result_recorded', $viewing, [
                'from' => $before['result'],
                'to' => $validated['result'],
                'has_customer_feedback' => filled($validated['customer_feedback'] ?? null),
                'has_rejection_reason' => filled($validated['rejection_reason'] ?? null),
            ]);
            app(WorkflowNotificationService::class)->notifyViewing($request, $viewing, 'result_recorded', $auditEvent);

            return $viewing;
        });
    }

    private function authorize(User $actor, Department $department): void
    {
        if (! $actor->canWorkInDepartment($department)) {
            abort(403);
        }
    }

    private function ensureOpen(Model $request): void
    {
        if ($request instanceof RentalRequest && ! $request->includesPropertyRental()) {
            throw ValidationException::withMessages(['request' => 'لا يمكن تسجيل ترشيحات أو معاينات لطلب سيارة فقط.']);
        }
        if ($request->status->value !== 'active') {
            throw ValidationException::withMessages(['request' => 'لا يمكن تسجيل ترشيحات أو معاينات لطلب غير نشط.']);
        }
    }

    private function requestClass(Department $department): string
    {
        return $department === Department::Rental ? RentalRequest::class : ResaleRequest::class;
    }

    private function recommendationClass(Department $department): string
    {
        return $department === Department::Rental ? RentalRecommendation::class : ResaleRecommendation::class;
    }

    private function inspectionClass(Department $department): string
    {
        return $department === Department::Rental ? RentalFieldInspection::class : ResaleFieldInspection::class;
    }

    private function viewingClass(Department $department): string
    {
        return $department === Department::Rental ? RentalViewing::class : ResaleViewing::class;
    }

    /** @param array<string, mixed> $data @return array<string, mixed> */
    private function validateRecommendationData(array $data): array
    {
        foreach (['unit_code', 'listing_code', 'unit_type', 'location_description', 'notes'] as $stringField) {
            if (array_key_exists($stringField, $data) && is_string($data[$stringField])) {
                $trimmed = trim($data[$stringField]);
                $data[$stringField] = $trimmed === '' ? null : $trimmed;
            }
        }

        $validated = Validator::make($data, [
            'unit_code' => ['nullable', 'string', 'max:100'],
            'listing_code' => ['nullable', 'digits_between:1,30'],
            'unit_type' => ['nullable', 'string', 'max:80'],
            'unit_area' => ['nullable', 'numeric', 'gt:0', 'max:99999999'],
            'location_description' => ['nullable', 'string', 'max:10000'],
            'asking_price' => ['nullable', 'numeric', 'gte:0', 'max:9999999999999'],
            'currency' => ['required', Rule::in(['EGP', 'USD'])],
            'notes' => ['nullable', 'string', 'max:10000'],
        ])->validate();

        if (blank($validated['unit_code'] ?? null)
            && blank($validated['listing_code'] ?? null)
            && blank($validated['unit_type'] ?? null)
            && blank($validated['location_description'] ?? null)) {
            throw ValidationException::withMessages(['listing_code' => 'أدخل كود الإعلان أو نوع الوحدة أو وصف الموقع للتعرف على الوحدة.']);
        }

        return $validated;
    }

    /** @param array<string, mixed> $validated */
    private function assertNoDuplicateCodes(Department $department, int $requestId, array $validated, ?int $ignoreRecommendationId = null): void
    {
        $modelClass = $this->recommendationClass($department);

        if (filled($validated['unit_code'] ?? null)) {
            $duplicateUnit = $modelClass::query()
                ->where('request_id', $requestId)
                ->where('unit_code', $validated['unit_code'])
                ->when($ignoreRecommendationId !== null, fn ($q) => $q->whereKeyNot($ignoreRecommendationId))
                ->exists();

            if ($duplicateUnit) {
                throw ValidationException::withMessages(['unit_code' => 'يوجد ترشيح آخر بنفس كود الوحدة على هذا الطلب.']);
            }
        }

        if (filled($validated['listing_code'] ?? null)) {
            $duplicateListing = $modelClass::query()
                ->where('request_id', $requestId)
                ->where('listing_code', $validated['listing_code'])
                ->when($ignoreRecommendationId !== null, fn ($q) => $q->whereKeyNot($ignoreRecommendationId))
                ->exists();

            if ($duplicateListing) {
                throw ValidationException::withMessages(['listing_code' => 'يوجد ترشيح آخر بنفس كود الإعلان (Listing) على هذا الطلب.']);
            }
        }
    }

    private function audit(User $actor, Department $department, string $event, Model $subject, array $after, ?array $before = null): AuditEvent
    {
        return AuditEvent::query()->create([
            'actor_user_id' => $actor->id,
            'department' => $department->value,
            'event_key' => $event,
            'subject_type' => $subject::class,
            'subject_id' => $subject->getKey(),
            'before_values' => $before,
            'after_values' => $after,
            'reason' => null,
            'created_at' => now(),
        ]);
    }
}
