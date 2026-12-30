<?php

namespace App\Services;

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
use App\Enums\RentalRequestStage;
use App\Enums\RentalTerm;
use App\Enums\RequestClientCategory;
use App\Enums\RequestOutcome;
use App\Enums\RequestStatus;
use App\Enums\RequestUnitType;
use App\Enums\ResaleRequestStage;
use App\Models\AuditEvent;
use App\Models\RentalArea;
use App\Models\RentalBroker;
use App\Models\RentalCustomer;
use App\Models\RentalLeadSource;
use App\Models\RentalRequest;
use App\Models\RentalRequestCloseReason;
use App\Models\RentalRequestReassignment;
use App\Models\ResaleArea;
use App\Models\ResaleBroker;
use App\Models\ResaleCustomer;
use App\Models\ResaleLeadSource;
use App\Models\ResaleRequest;
use App\Models\ResaleRequestCloseReason;
use App\Models\ResaleRequestReassignment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RequestService
{
    public function requestReassignment(User $actor, Department $department, int $requestId, int $targetUserId, string $reason): Model
    {
        $this->authorizeDepartment($actor, $department);
        $reason = trim($reason);
        if ($actor->canManageDepartment($department)) {
            throw ValidationException::withMessages(['request' => 'يستخدم المدير إعادة التعيين المباشرة بدل طلب الموافقة.']);
        }

        $validated = Validator::make(['target_user_id' => $targetUserId, 'reason' => $reason], [
            'target_user_id' => ['required', 'integer', 'exists:users,id'],
            'reason' => ['required', 'string', 'max:10000'],
        ])->validate();
        $target = User::query()->findOrFail($validated['target_user_id']);
        if (! $target->canWorkInDepartment($department)) {
            throw ValidationException::withMessages(['target_user_id' => 'الموظف المختار ليس عضوًا في هذا القسم.']);
        }
        if ($target->is_company_manager) {
            throw ValidationException::withMessages(['target_user_id' => 'إعادة التعيين إلى مدير تحتاج إجراءً خاصًا غير متاح حاليًا.']);
        }
        if ((int) $target->id === (int) $actor->id) {
            throw ValidationException::withMessages(['target_user_id' => 'اختر موظفًا آخر في القسم.']);
        }

        $classes = $this->classesFor($department);
        $reassignmentClass = $this->reassignmentClassFor($department);

        return DB::transaction(function () use ($classes, $reassignmentClass, $requestId, $target, $actor, $department, $validated): Model {
            $request = $classes['request']::query()->lockForUpdate()->findOrFail($requestId);
            if ((int) $request->owner_user_id !== (int) $actor->id) {
                throw new AuthorizationException('يمكن لمسؤول الطلب الحالي فقط تقديم طلب تغيير المسؤول.');
            }
            if ($request->status === RequestStatus::Closed) {
                throw ValidationException::withMessages(['request' => 'لا يمكن إعادة تعيين طلب مغلق.']);
            }
            if ((int) $request->owner_user_id === (int) $target->id) {
                throw ValidationException::withMessages(['target_user_id' => 'الموظف المختار مسؤول الطلب بالفعل.']);
            }
            if ($reassignmentClass::query()->where('request_id', $requestId)->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages(['request' => 'يوجد طلب إعادة تعيين بانتظار قرار المدير بالفعل.']);
            }

            $reassignment = $reassignmentClass::query()->create([
                'request_id' => $requestId,
                'requested_by' => $actor->id,
                'from_user_id' => $request->owner_user_id,
                'to_user_id' => $target->id,
                'reason' => trim($validated['reason']),
                'status' => 'pending',
            ]);
            $auditEvent = $this->recordAuditEvent($actor, $department, 'request.reassignment.requested', $request, [
                'owner_user_id' => $request->owner_user_id,
            ], [
                'owner_user_id' => $request->owner_user_id,
                'target_user_id' => $target->id,
                'reassignment_id' => $reassignment->getKey(),
                'status' => 'pending',
            ], $validated['reason']);
            app(WorkflowNotificationService::class)->notifyReassignmentRequested($request, $reassignment, $department, $auditEvent);

            return $reassignment;
        });
    }

    public function decideReassignment(User $actor, Department $department, int $requestId, bool $approved, ?string $decisionReason = null): Model
    {
        if (! $actor->canManageDepartment($department)) {
            throw new AuthorizationException('إدارة طلبات إعادة التعيين متاحة لمدير القسم فقط.');
        }

        $decisionReason = filled($decisionReason) ? trim((string) $decisionReason) : null;
        if ($decisionReason !== null && mb_strlen($decisionReason) > 2000) {
            throw ValidationException::withMessages(['decision_reason' => 'يجب ألا يتجاوز سبب الرفض 2000 حرف.']);
        }

        $classes = $this->classesFor($department);
        $reassignmentClass = $this->reassignmentClassFor($department);

        return DB::transaction(function () use ($classes, $reassignmentClass, $requestId, $actor, $department, $approved, $decisionReason): Model {
            $request = $classes['request']::query()->lockForUpdate()->findOrFail($requestId);
            $reassignment = $reassignmentClass::query()
                ->where('request_id', $requestId)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->latest('id')
                ->firstOrFail();

            if ($request->status === RequestStatus::Closed || (int) $request->owner_user_id !== (int) $reassignment->from_user_id) {
                throw ValidationException::withMessages(['request' => 'تغير الطلب منذ إرسال إعادة التعيين، ولا يمكن اعتمادها.']);
            }
            if ($approved) {
                if ((int) $reassignment->to_user_id === (int) $actor->id) {
                    throw ValidationException::withMessages(['request' => 'لا يمكن للمدير اعتماد طلب يستهدف تعيينه هو؛ يلزم حسم هذا المسار قبل التنفيذ.']);
                }
                $target = User::query()->findOrFail($reassignment->to_user_id);
                if (! $target->canWorkInDepartment($department)) {
                    throw ValidationException::withMessages(['request' => 'الموظف المستهدف لم يعد عضوًا في القسم.']);
                }
                if ($target->is_company_manager) {
                    throw ValidationException::withMessages(['request' => 'إعادة التعيين إلى مدير تحتاج إجراءً خاصًا غير متاح حاليًا.']);
                }
            }

            $previousOwnerId = (int) $request->owner_user_id;
            $reassignment->status = $approved ? 'approved' : 'rejected';
            $reassignment->decision_reason = $approved ? null : $decisionReason;
            $reassignment->decided_by = $actor->id;
            $reassignment->decided_at = now();
            $reassignment->save();

            if ($approved) {
                $request->owner_user_id = $reassignment->to_user_id;
                $request->save();
            }

            $auditEvent = $this->recordAuditEvent(
                $actor,
                $department,
                $approved ? 'request.reassignment.approved' : 'request.reassignment.rejected',
                $request,
                ['owner_user_id' => $previousOwnerId],
                [
                    'owner_user_id' => $request->owner_user_id,
                    'reassignment_id' => $reassignment->getKey(),
                    'requested_by' => $reassignment->requested_by,
                    'target_user_id' => $reassignment->to_user_id,
                    'status' => $reassignment->status,
                    'decided_by' => $actor->id,
                ],
                $approved ? $reassignment->reason : ($decisionReason ?? $reassignment->reason),
            );

            if ($approved) {
                app(WorkflowNotificationService::class)->notifyAssignment($request, $auditEvent);
            }
            app(WorkflowNotificationService::class)->notifyReassignmentDecision($request, $reassignment, $department, $auditEvent, $approved);

            return $request;
        });
    }

    public function cancelReassignment(User $actor, Department $department, int $requestId): Model
    {
        $this->authorizeDepartment($actor, $department);
        $classes = $this->classesFor($department);
        $reassignmentClass = $this->reassignmentClassFor($department);

        return DB::transaction(function () use ($classes, $reassignmentClass, $requestId, $actor, $department): Model {
            $request = $classes['request']::query()->lockForUpdate()->findOrFail($requestId);
            $reassignment = $reassignmentClass::query()
                ->where('request_id', $requestId)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->latest('id')
                ->firstOrFail();

            if ((int) $reassignment->requested_by !== (int) $actor->id) {
                throw new AuthorizationException('إلغاء طلب إعادة التعيين متاح لمقدم الطلب فقط.');
            }

            $reassignment->status = 'cancelled';
            $reassignment->decided_at = now();
            $reassignment->save();

            $this->recordAuditEvent($actor, $department, 'request.reassignment.cancelled', $request,
                ['owner_user_id' => $request->owner_user_id],
                [
                    'owner_user_id' => $request->owner_user_id,
                    'reassignment_id' => $reassignment->getKey(),
                    'requested_by' => $reassignment->requested_by,
                    'target_user_id' => $reassignment->to_user_id,
                    'status' => 'cancelled',
                ],
                $reassignment->reason,
            );
            app(WorkflowNotificationService::class)->retirePendingReassignmentNotifications($request);

            return $reassignment;
        });
    }

    public function reassignDirectly(User $actor, Department $department, int $requestId, int $targetUserId, string $reason): Model
    {
        if (! $actor->canManageDepartment($department)) {
            throw new AuthorizationException('إعادة التعيين المباشرة متاحة لمدير القسم فقط.');
        }
        $reason = trim($reason);

        $validated = Validator::make(['target_user_id' => $targetUserId, 'reason' => $reason], [
            'target_user_id' => ['required', 'integer', 'exists:users,id'],
            'reason' => ['required', 'string', 'max:10000'],
        ])->validate();
        $target = User::query()->findOrFail($validated['target_user_id']);
        if (! $target->canWorkInDepartment($department)) {
            throw ValidationException::withMessages(['target_user_id' => 'الموظف المختار ليس عضوًا في هذا القسم.']);
        }
        if ($target->is_company_manager) {
            throw ValidationException::withMessages(['target_user_id' => 'إعادة التعيين إلى مدير تحتاج إجراءً خاصًا غير متاح حاليًا.']);
        }
        if ((int) $target->id === (int) $actor->id) {
            throw ValidationException::withMessages(['target_user_id' => 'لا يمكن تعيين المدير لنفسه من هذا الإجراء.']);
        }

        $classes = $this->classesFor($department);
        $reassignmentClass = $this->reassignmentClassFor($department);

        return DB::transaction(function () use ($classes, $reassignmentClass, $requestId, $target, $actor, $department, $validated): Model {
            $request = $classes['request']::query()->lockForUpdate()->findOrFail($requestId);
            if ($request->status === RequestStatus::Closed) {
                throw ValidationException::withMessages(['request' => 'لا يمكن إعادة تعيين طلب مغلق.']);
            }
            if ((int) $request->owner_user_id === (int) $target->id) {
                throw ValidationException::withMessages(['target_user_id' => 'الموظف المختار مسؤول الطلب بالفعل.']);
            }
            if ($reassignmentClass::query()->where('request_id', $requestId)->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages(['request' => 'احسم طلب إعادة التعيين المعلق قبل إعادة التعيين المباشرة.']);
            }

            $previousOwnerId = (int) $request->owner_user_id;
            $followUpAt = $request->next_follow_up_at?->toIso8601String();
            $request->owner_user_id = $target->id;
            $request->save();
            $auditEvent = $this->recordAuditEvent($actor, $department, 'request.reassignment.direct', $request, [
                'owner_user_id' => $previousOwnerId,
                'next_follow_up_at' => $followUpAt,
            ], [
                'owner_user_id' => $target->id,
                'next_follow_up_at' => $followUpAt,
            ], $validated['reason']);
            app(WorkflowNotificationService::class)->notifyAssignment($request, $auditEvent);

            return $request;
        });
    }

    /** @param array<string, mixed> $data */
    public function updateDetails(User $actor, Department $department, int $requestId, array $data): Model
    {
        $this->authorizeDepartment($actor, $department);
        $classes = $this->classesFor($department);
        $request = $classes['request']::query()->findOrFail($requestId);

        $leadSourceData = app(LeadSourceAttributionValidator::class)->validateForUpdate($department, $request, $data, preserveNullUnknown: true);

        $editable = [
            'customer_id', 'broker_id', 'client_nationality', 'area_id', 'contact_party',
            'client_category', 'unit_type', 'unit_type_other', 'budget_declared', 'budget_targeted', 'budget_currency',
            'other_requirements', 'notes',
        ];
        $editable = $department === Department::Rental
            ? [...$editable, 'bedrooms', 'occupants', 'rental_term', 'rental_term_count', 'finishing', 'finishing_other', 'floor_preference', 'elevator_required', 'car_driver_option', 'car_pickup_date', 'car_return_date', 'car_type_preference', 'car_budget_declared', 'car_budget_targeted', 'car_budget_currency', 'car_budget_basis']
            : [...$editable, 'area_min', 'area_max', 'occupants', 'bedrooms', 'bathrooms', 'building_year', 'elevator_required', 'water_meter', 'electricity_meter_type', 'gas_available'];
        if ($request instanceof RentalRequest && array_key_exists('service_type', $data)) {
            $requestedServiceType = RentalRequestServiceType::tryFrom((string) $data['service_type']);
            $currentServiceType = $request->service_type ?? RentalRequestServiceType::Property;

            if ($requestedServiceType !== $currentServiceType) {
                throw ValidationException::withMessages(['service_type' => 'نوع الخدمة ثابت بعد تسجيل الطلب. أنشئ طلبًا منفصلًا للخدمة الأخرى.']);
            }
        }
        $submitted = array_intersect_key($data, array_flip($editable));
        $data = array_replace(
            array_intersect_key($request->getAttributes(), array_flip($editable)),
            $submitted,
        );
        $serviceType = $department === Department::Rental
            ? ($request->service_type ?? RentalRequestServiceType::Property)
            : null;

        if ($serviceType !== null) {
            if (! $serviceType->includesProperty()) {
                foreach (['area_id', 'client_category', 'unit_type', 'unit_type_other', 'bedrooms', 'occupants', 'rental_term', 'rental_term_count', 'finishing', 'finishing_other', 'floor_preference', 'elevator_required', 'budget_declared', 'budget_targeted', 'budget_currency'] as $field) {
                    $data[$field] = null;
                }
            }
            if (! $serviceType->includesCar()) {
                foreach (['car_driver_option', 'car_pickup_date', 'car_return_date', 'car_type_preference', 'car_budget_declared', 'car_budget_targeted', 'car_budget_currency', 'car_budget_basis'] as $field) {
                    $data[$field] = null;
                }
            }
        }

        if (! array_key_exists('contact_party', $submitted)) {
            if (! empty($data['customer_id']) && empty($data['broker_id'])) {
                $data['contact_party'] = ContactParty::Customer->value;
            } elseif (! empty($data['broker_id']) && empty($data['customer_id'])) {
                $data['contact_party'] = ContactParty::Broker->value;
            }
        }

        // Clear dependent descriptions only when their selector changes to an incompatible source.
        if (array_key_exists('unit_type', $submitted)
            && $data['unit_type'] !== RequestUnitType::Other->value
            && ! array_key_exists('unit_type_other', $submitted)) {
            $data['unit_type_other'] = null;
        }
        if ($department === Department::Rental
            && array_key_exists('finishing', $submitted)
            && $data['finishing'] !== RentalFurnishingType::Other->value
            && ! array_key_exists('finishing_other', $submitted)) {
            $data['finishing_other'] = null;
        }

        $rules = [
            'customer_id' => ['nullable', 'integer', Rule::exists($classes['customer']::query()->getModel()->getTable(), 'id')],
            'broker_id' => ['nullable', 'integer', Rule::exists($classes['broker']::query()->getModel()->getTable(), 'id')],
            'client_nationality' => ['nullable', 'string', 'max:100'],
            'area_id' => [
                $department === Department::Rental && $serviceType?->includesProperty() === false ? 'nullable' : 'required',
                'integer',
                Rule::exists($classes['area_table'], 'id'),
            ],
            'contact_party' => ['nullable', Rule::enum(ContactParty::class)],
            'client_category' => ['nullable', Rule::enum(RequestClientCategory::class)],
            'unit_type' => ['nullable', Rule::enum(RequestUnitType::class)],
            'unit_type_other' => ['nullable', 'string', 'max:255'],
            'budget_declared' => ['nullable', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'budget_targeted' => ['nullable', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'budget_currency' => ['nullable', Rule::in(['EGP', 'USD'])],
            'other_requirements' => ['nullable', 'string', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ];

        if ($department === Department::Rental) {
            $rules += [
                'car_driver_option' => [$serviceType?->includesCar() ? 'required' : 'nullable', Rule::enum(CarRentalDriverOption::class)],
                'car_pickup_date' => ['nullable', 'date'],
                'car_return_date' => ['nullable', 'date', ...(filled($data['car_pickup_date'] ?? null) ? ['after_or_equal:car_pickup_date'] : [])],
                'car_type_preference' => ['nullable', 'string', 'max:255'],
                'car_budget_declared' => ['nullable', 'numeric', 'min:0.01', 'max:9999999999999.99'],
                'car_budget_targeted' => ['nullable', 'numeric', 'min:0.01', 'max:9999999999999.99'],
                'car_budget_currency' => ['nullable', Rule::in(['EGP', 'USD'])],
                'car_budget_basis' => [$serviceType?->includesCar() && (filled($data['car_budget_declared'] ?? null) || filled($data['car_budget_targeted'] ?? null)) ? 'required' : 'nullable', Rule::enum(CarRentalBudgetBasis::class)],
                'bedrooms' => ['nullable', 'integer', 'min:1', 'max:100'],
                'occupants' => ['nullable', 'integer', 'min:1', 'max:1000'],
                'rental_term' => ['nullable', Rule::enum(RentalTerm::class)],
                'rental_term_count' => ['nullable', 'integer', 'min:1', 'max:3650'],
                'finishing' => ['nullable', 'string', 'max:40'],
                'finishing_other' => ['nullable', 'string', 'max:255'],
                'floor_preference' => ['nullable', Rule::enum(FloorPreference::class)],
                'elevator_required' => ['nullable', 'boolean'],
            ];
        } else {
            $rules += [
                'area_min' => ['nullable', 'numeric', 'gt:0', 'max:99999999.99'],
                'area_max' => ['nullable', 'numeric', 'gt:0', 'max:99999999.99'],
                'occupants' => ['nullable', 'integer', 'min:1', 'max:1000'],
                'bedrooms' => ['nullable', 'integer', 'min:1', 'max:100'],
                'bathrooms' => ['nullable', 'integer', 'min:1', 'max:100'],
                'building_year' => ['nullable', 'integer', 'min:1800', 'max:'.now()->format('Y')],
                'elevator_required' => ['nullable', 'boolean'],
                'water_meter' => ['nullable', 'boolean'],
                'electricity_meter_type' => ['nullable', Rule::enum(ElectricityMeterType::class)],
                'gas_available' => ['nullable', 'boolean'],
            ];
        }

        $validator = Validator::make($data, $rules, [
            'car_return_date.after_or_equal' => 'يجب ألا يسبق تاريخ إعادة السيارة تاريخ استلامها.',
        ]);
        $validator->after(function ($validator) use ($data, $classes, $department, $request, $serviceType): void {
            $customerId = $data['customer_id'];
            $brokerId = $data['broker_id'];
            $contactParty = $data['contact_party'];

            if (! $customerId && ! $brokerId) {
                $validator->errors()->add('customer_id', 'يجب ربط الطلب بعميل معروف أو وسيط واحد على الأقل.');
            }
            if ($customerId && $brokerId && ! $contactParty) {
                $validator->errors()->add('contact_party', 'حدد العميل أو الوسيط كجهة الاتصال الحالية.');
            }
            if ($contactParty === ContactParty::Customer->value && ! $customerId) {
                $validator->errors()->add('contact_party', 'يجب ربط العميل قبل اختياره كجهة اتصال.');
            }
            if ($contactParty === ContactParty::Broker->value && ! $brokerId) {
                $validator->errors()->add('contact_party', 'يجب ربط الوسيط قبل اختياره كجهة اتصال.');
            }
            $currentCustomerIsArchived = $customerId
                && (int) $request->customer_id === (int) $customerId
                && $classes['customer']::withTrashed()->whereKey($customerId)->whereNotNull('deleted_at')->exists();
            if ($customerId && ! $classes['customer']::query()->whereKey($customerId)->exists() && ! $currentCustomerIsArchived) {
                $validator->errors()->add('customer_id', 'العميل غير موجود في هذا القسم.');
            }
            if (filled($data['area_id'] ?? null)) {
                $currentAreaIsArchived = (int) $request->area_id === (int) $data['area_id']
                    && $classes['area']::withTrashed()->whereKey($data['area_id'])->whereNotNull('deleted_at')->exists();
                if (! $classes['area']::query()->whereKey($data['area_id'])->exists() && ! $currentAreaIsArchived) {
                    $validator->errors()->add('area_id', 'المنطقة غير متاحة للطلبات الجديدة.');
                }
            }
            if ($brokerId && ! $classes['broker']::query()->whereKey($brokerId)->exists()) {
                $validator->errors()->add('broker_id', 'الوسيط غير موجود في هذا القسم.');
            }
            if ($serviceType?->includesProperty() && $data['unit_type'] === RequestUnitType::Other->value && empty($data['unit_type_other'])) {
                $validator->errors()->add('unit_type_other', 'اكتب نوع الوحدة عند اختيار «أخرى».');
            }
            if ($serviceType?->includesProperty() && $data['unit_type'] !== RequestUnitType::Other->value && ! empty($data['unit_type_other'])) {
                $validator->errors()->add('unit_type_other', 'يُستخدم هذا الوصف مع نوع الوحدة «أخرى» فقط.');
            }
            if ($department === Department::Rental && $serviceType?->includesProperty()) {
                $finishing = $data['finishing'] ?? null;
                $isNewFurnishing = filled($finishing) && array_key_exists($finishing, RentalFurnishingType::options());
                $isUnchangedLegacy = filled($finishing)
                    && $finishing === $request->getRawOriginal('finishing')
                    && in_array($finishing, array_map(fn (FinishingLevel $level): string => $level->value, FinishingLevel::cases()), true);

                if (filled($finishing) && ! $isNewFurnishing && ! $isUnchangedLegacy) {
                    $validator->errors()->add('finishing', 'اختر نوع فرش متاحًا.');
                }
                if ($finishing === RentalFurnishingType::Other->value && empty($data['finishing_other'])) {
                    $validator->errors()->add('finishing_other', 'اكتب نوع الفرش عند اختيار «أخرى».');
                }
                if ($finishing !== RentalFurnishingType::Other->value && ! empty($data['finishing_other'])) {
                    $validator->errors()->add('finishing_other', 'يُستخدم هذا الوصف مع نوع الفرش «أخرى» فقط.');
                }
            } elseif ($department !== Department::Rental && $data['area_min'] && $data['area_max'] && $data['area_min'] > $data['area_max']) {
                $validator->errors()->add('area_max', 'يجب ألا تقل المساحة القصوى عن المساحة الدنيا.');
            }

        });

        $attributes = [...$validator->validate(), ...$leadSourceData];
        if (! $attributes['contact_party']) {
            $attributes['contact_party'] = $attributes['customer_id'] ? ContactParty::Customer : ContactParty::Broker;
        }
        $attributes['budget_currency'] = ($attributes['budget_declared'] || $attributes['budget_targeted'])
            ? ($attributes['budget_currency'] ?: 'EGP')
            : null;
        if ($department === Department::Rental) {
            $attributes['car_budget_currency'] = ($attributes['car_budget_declared'] || $attributes['car_budget_targeted'])
                ? ($attributes['car_budget_currency'] ?: 'EGP')
                : null;
            $attributes['car_budget_basis'] = ($attributes['car_budget_declared'] || $attributes['car_budget_targeted'])
                ? $attributes['car_budget_basis']
                : null;
        }

        $before = [];
        $after = [];
        foreach ($attributes as $key => $value) {
            $current = $request->getAttribute($key);
            $current = $current instanceof \BackedEnum ? $current->value : $current;
            $normalized = $value instanceof \BackedEnum ? $value->value : $value;
            if ((string) ($current ?? '') !== (string) ($normalized ?? '')) {
                $before[$key] = $current;
                $after[$key] = $normalized;
            }
        }

        if ($after === []) {
            return $request;
        }

        return DB::transaction(function () use ($classes, $requestId, $attributes, $department, $actor, $serviceType): Model {
            $request = $classes['request']::query()->lockForUpdate()->findOrFail($requestId);
            if ($request instanceof RentalRequest
                && $serviceType !== null
                && ($request->service_type ?? RentalRequestServiceType::Property) !== $serviceType) {
                throw ValidationException::withMessages(['service_type' => 'تغير نوع الطلب أثناء التعديل. أعد فتح الطلب وراجع بياناته قبل الحفظ.']);
            }

            $before = [];
            $after = [];
            foreach ($attributes as $key => $value) {
                $current = $this->normalizeAuditComparisonValue($key, $request->getAttribute($key));
                $normalized = $this->normalizeAuditComparisonValue($key, $value);
                if ($current !== $normalized) {
                    $before[$key] = $current;
                    $after[$key] = $normalized;
                }
            }

            if ($after === []) {
                return $request;
            }

            $request->fill($attributes);
            $request->save();
            $auditEvent = AuditEvent::query()->create([
                'actor_user_id' => $actor->id,
                'department' => $department->value,
                'event_key' => 'request.details_updated',
                'subject_type' => $request::class,
                'subject_id' => $request->getKey(),
                'before_values' => $this->auditSnapshot($before),
                'after_values' => $this->auditSnapshot($after),
                'reason' => null,
                'created_at' => now(),
            ]);
            app(WorkflowNotificationService::class)->notifyRequestAction($request, $actor, 'تعديل بيانات الطلب', $auditEvent);

            return $request;
        });
    }

    /** @param array<string, mixed> $data */
    public function create(User $actor, Department $department, array $data): Model
    {
        $this->authorizeDepartment($actor, $department);

        $classes = $this->classesFor($department);
        $data['owner_user_id'] ??= $actor->id;
        $serviceType = null;
        if ($department === Department::Rental) {
            $data['service_type'] ??= RentalRequestServiceType::Property->value;
            $serviceType = RentalRequestServiceType::tryFrom((string) $data['service_type']) ?? RentalRequestServiceType::Property;
            $data['car_stage'] = $serviceType->includesCar() ? CarRentalRequestStage::Intake->value : null;
            if (! $serviceType->includesProperty()) {
                foreach (['area_id', 'client_category', 'unit_type', 'unit_type_other', 'bedrooms', 'occupants', 'rental_term', 'rental_term_count', 'finishing', 'finishing_other', 'floor_preference', 'elevator_required', 'budget_declared', 'budget_targeted', 'budget_currency'] as $field) {
                    $data[$field] = null;
                }
            }
            if (! $serviceType->includesCar()) {
                foreach (['car_stage', 'car_driver_option', 'car_pickup_date', 'car_return_date', 'car_type_preference', 'car_budget_declared', 'car_budget_targeted', 'car_budget_currency', 'car_budget_basis'] as $field) {
                    $data[$field] = null;
                }
            }
        }

        $leadSourceData = app(LeadSourceAttributionValidator::class)->validateForCreate($department, $data);

        $rules = [
            'customer_id' => ['nullable', 'integer', Rule::exists($classes['customer']::query()->getModel()->getTable(), 'id')],
            'broker_id' => ['nullable', 'integer', Rule::exists($classes['broker']::query()->getModel()->getTable(), 'id')],
            'client_nationality' => ['nullable', 'string', 'max:100'],
            'area_id' => [
                $department === Department::Rental && $serviceType?->includesProperty() === false ? 'nullable' : 'required',
                'integer',
                Rule::exists($classes['area_table'], 'id'),
            ],
            'owner_user_id' => ['required', 'integer', 'exists:users,id'],
            'contact_party' => ['nullable', Rule::enum(ContactParty::class)],
            'client_category' => ['nullable', Rule::enum(RequestClientCategory::class)],
            'next_follow_up_at' => ['required', 'date', 'after:now'],
            'notes' => ['nullable', 'string', 'max:10000'],
            'budget_declared' => ['nullable', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'budget_targeted' => ['nullable', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'budget_currency' => ['sometimes', 'nullable', Rule::in(['EGP', 'USD'])],
        ];

        if ($department === Department::Rental) {
            $rules += [
                'service_type' => ['required', Rule::enum(RentalRequestServiceType::class)],
                'car_stage' => [$serviceType?->includesCar() ? 'required' : 'nullable', Rule::enum(CarRentalRequestStage::class)],
                'car_driver_option' => [$serviceType?->includesCar() ? 'required' : 'nullable', Rule::enum(CarRentalDriverOption::class)],
                'car_pickup_date' => ['nullable', 'date'],
                'car_return_date' => ['nullable', 'date', ...(filled($data['car_pickup_date'] ?? null) ? ['after_or_equal:car_pickup_date'] : [])],
                'car_type_preference' => ['nullable', 'string', 'max:255'],
                'car_budget_declared' => ['nullable', 'numeric', 'min:0.01', 'max:9999999999999.99'],
                'car_budget_targeted' => ['nullable', 'numeric', 'min:0.01', 'max:9999999999999.99'],
                'car_budget_currency' => ['nullable', Rule::in(['EGP', 'USD'])],
                'car_budget_basis' => [$serviceType?->includesCar() && (filled($data['car_budget_declared'] ?? null) || filled($data['car_budget_targeted'] ?? null)) ? 'required' : 'nullable', Rule::enum(CarRentalBudgetBasis::class)],
                'unit_type' => ['nullable', Rule::enum(RequestUnitType::class)],
                'unit_type_other' => ['nullable', 'string', 'max:255'],
                'bedrooms' => ['nullable', 'integer', 'min:1', 'max:100'],
                'occupants' => ['nullable', 'integer', 'min:1', 'max:1000'],
                'rental_term' => ['nullable', Rule::enum(RentalTerm::class)],
                'rental_term_count' => ['nullable', 'integer', 'min:1', 'max:3650'],
                'finishing' => ['nullable', Rule::enum(RentalFurnishingType::class)],
                'finishing_other' => ['nullable', 'string', 'max:255'],
                'floor_preference' => ['nullable', Rule::enum(FloorPreference::class)],
                'elevator_required' => ['nullable', 'boolean'],
                'other_requirements' => ['nullable', 'string', 'max:10000'],
            ];
        } else {
            $rules += [
                'unit_type' => ['nullable', Rule::enum(RequestUnitType::class)],
                'unit_type_other' => ['nullable', 'string', 'max:255'],
                'area_min' => ['nullable', 'numeric', 'gt:0', 'max:99999999.99'],
                'area_max' => ['nullable', 'numeric', 'gt:0', 'max:99999999.99'],
                'occupants' => ['nullable', 'integer', 'min:1', 'max:1000'],
                'bedrooms' => ['nullable', 'integer', 'min:1', 'max:100'],
                'bathrooms' => ['nullable', 'integer', 'min:1', 'max:100'],
                'building_year' => ['nullable', 'integer', 'min:1800', 'max:'.now()->format('Y')],
                'elevator_required' => ['nullable', 'boolean'],
                'water_meter' => ['nullable', 'boolean'],
                'electricity_meter_type' => ['nullable', Rule::enum(ElectricityMeterType::class)],
                'gas_available' => ['nullable', 'boolean'],
                'other_requirements' => ['nullable', 'string', 'max:10000'],
            ];
        }

        $validator = Validator::make($data, $rules, [
            'car_return_date.after_or_equal' => 'يجب ألا يسبق تاريخ إعادة السيارة تاريخ استلامها.',
        ]);
        $validator->after(function ($validator) use ($data, $actor, $department, $classes): void {
            $customerId = $data['customer_id'] ?? null;
            $brokerId = $data['broker_id'] ?? null;
            $contactParty = $data['contact_party'] ?? null;

            if (! $customerId && ! $brokerId) {
                $validator->errors()->add('customer_id', 'يجب ربط الطلب بعميل معروف أو وسيط واحد على الأقل.');
            }

            if ($customerId && $brokerId && ! $contactParty) {
                $validator->errors()->add('contact_party', 'حدد العميل أو الوسيط كجهة الاتصال الحالية.');
            }

            if ($contactParty === ContactParty::Customer->value && ! $customerId) {
                $validator->errors()->add('contact_party', 'يجب ربط العميل قبل اختياره كجهة اتصال.');
            }

            if ($contactParty === ContactParty::Broker->value && ! $brokerId) {
                $validator->errors()->add('contact_party', 'يجب ربط الوسيط قبل اختياره كجهة اتصال.');
            }

            if (($data['area_min'] ?? null) && ($data['area_max'] ?? null) && $data['area_min'] > $data['area_max']) {
                $validator->errors()->add('area_max', 'يجب ألا تقل المساحة القصوى عن المساحة الدنيا.');
            }

            $ownerId = (int) ($data['owner_user_id'] ?? 0);
            $owner = User::query()->find($ownerId);
            if ($owner && ! $owner->canWorkInDepartment($department)) {
                $validator->errors()->add('owner_user_id', 'المسؤول المختار ليس عضوًا في هذا القسم.');
            }
            if ($ownerId !== (int) $actor->id && ! $actor->canManageDepartment($department)) {
                $validator->errors()->add('owner_user_id', 'يمكن للموظف إسناد الطلب لنفسه فقط.');
            }

            // These classes are department-specific; validating against them prevents cross-section links.
            if ($customerId && ! $classes['customer']::query()->whereKey($customerId)->exists()) {
                $validator->errors()->add('customer_id', 'العميل غير موجود في هذا القسم.');
            }
            if (filled($data['area_id'] ?? null) && ! $classes['area']::query()->whereKey($data['area_id'])->exists()) {
                $validator->errors()->add('area_id', 'المنطقة غير متاحة للطلبات الجديدة.');
            }
            if ($brokerId && ! $classes['broker']::query()->whereKey($brokerId)->exists()) {
                $validator->errors()->add('broker_id', 'الوسيط غير موجود في هذا القسم.');
            }

            if (($data['unit_type'] ?? null) === RequestUnitType::Other->value && empty($data['unit_type_other'])) {
                $validator->errors()->add('unit_type_other', 'اكتب نوع الوحدة عند اختيار «أخرى».');
            }
            if (($data['unit_type'] ?? null) !== RequestUnitType::Other->value && ! empty($data['unit_type_other'])) {
                $validator->errors()->add('unit_type_other', 'يُستخدم هذا الوصف مع نوع الوحدة «أخرى» فقط.');
            }
            if ($department === Department::Rental) {
                if (($data['finishing'] ?? null) === RentalFurnishingType::Other->value && empty($data['finishing_other'])) {
                    $validator->errors()->add('finishing_other', 'اكتب نوع الفرش عند اختيار «أخرى».');
                }
                if (($data['finishing'] ?? null) !== RentalFurnishingType::Other->value && ! empty($data['finishing_other'])) {
                    $validator->errors()->add('finishing_other', 'يُستخدم هذا الوصف مع نوع الفرش «أخرى» فقط.');
                }
            }
        });

        $attributes = [...$validator->validate(), ...$leadSourceData];
        $modelClass = $classes['request'];
        $request = new $modelClass;
        $request->fill($attributes);
        $request->status = RequestStatus::Active;
        $request->stage = $department === Department::Rental
            ? RentalRequestStage::UnitSearch
            : ResaleRequestStage::UnitSearch;
        if (! empty($attributes['budget_declared']) || ! empty($attributes['budget_targeted'])) {
            $request->budget_currency ??= 'EGP';
        } else {
            $request->budget_currency = null;
        }
        if ($request instanceof RentalRequest) {
            $request->car_budget_currency = (! empty($attributes['car_budget_declared']) || ! empty($attributes['car_budget_targeted']))
                ? (($attributes['car_budget_currency'] ?? null) ?: 'EGP')
                : null;
            $request->car_budget_basis = (! empty($attributes['car_budget_declared']) || ! empty($attributes['car_budget_targeted']))
                ? $attributes['car_budget_basis']
                : null;
        }

        if (! $request->contact_party) {
            $request->contact_party = $request->customer_id
                ? ContactParty::Customer
                : ContactParty::Broker;
        }

        return DB::transaction(function () use ($request, $department, $actor): Model {
            $request->save();
            if ($request->customer_id) {
                app(CustomerFollowUpService::class)->retireLegacyCaseReminder($department, (int) $request->customer_id);
            }
            if ($request instanceof RentalRequest) {
                if ($request->includesPropertyRental()) {
                    $this->recordStageChange($department, $request, null, RentalRequestStage::UnitSearch->value, $actor);
                }
                if ($request->includesCarRental() && $request->car_stage !== null) {
                    $this->recordStageChange($department, $request, null, $request->car_stage->value, $actor, field: 'car_stage');
                }
            } else {
                $this->recordStageChange($department, $request, null, ResaleRequestStage::UnitSearch->value, $actor);
            }
            $afterValues = ['status' => RequestStatus::Active->value];
            if (! ($request instanceof RentalRequest) || $request->includesPropertyRental()) {
                $afterValues['stage'] = $request->stage?->value;
            }
            if ($request instanceof RentalRequest && $request->includesCarRental()) {
                $afterValues['car_stage'] = $request->car_stage?->value;
            }
            if ($request instanceof RentalRequest) {
                $afterValues['service_type'] = $request->service_type?->value;
            }
            $afterValues += [
                'customer_id' => $request->customer_id,
                'broker_id' => $request->broker_id,
                'owner_user_id' => $request->owner_user_id,
            ];
            $auditEvent = $this->recordAuditEvent($actor, $department, 'request.created', $request, null, $afterValues, null);
            app(WorkflowNotificationService::class)->notifyAssignment($request, $auditEvent);

            return $request;
        });
    }

    public function linkCustomer(User $actor, Department $department, int $requestId, int $customerId, bool $makeContact = false): Model
    {
        $this->authorizeDepartment($actor, $department);
        $classes = $this->classesFor($department);

        if (! $classes['customer']::query()->whereKey($customerId)->exists()) {
            throw ValidationException::withMessages(['customer_id' => 'العميل غير موجود في هذا القسم.']);
        }

        return DB::transaction(function () use ($classes, $requestId, $customerId, $makeContact, $actor, $department): Model {
            $request = $classes['request']::query()->lockForUpdate()->findOrFail($requestId);

            if ($request->customer_id && (int) $request->customer_id !== $customerId) {
                throw ValidationException::withMessages(['customer_id' => 'الطلب مرتبط بالفعل بعميل آخر؛ لا يمكن استبدال العميل.']);
            }
            if ((int) $request->customer_id === $customerId && (! $makeContact || $request->contact_party === ContactParty::Customer)) {
                return $request;
            }

            $before = [
                'customer_id' => $request->customer_id,
                'contact_party' => $request->contact_party->value,
            ];

            $request->customer_id = $customerId;
            if ($makeContact) {
                $request->contact_party = ContactParty::Customer;
            }
            $request->save();

            if ($customerId) {
                app(CustomerFollowUpService::class)->retireLegacyCaseReminder($department, $customerId);
            }

            if ($request->status === RequestStatus::Closed) {
                app(CustomerFollowUpService::class)->createForClosedRequest($actor, $department, $request);
            }

            $deal = $request->deal;
            if ($deal) {
                $deal->customer_id = $customerId;
                $deal->save();
                app(CustomerFollowUpService::class)->startForDeal($actor, $department, $deal);
            }

            AuditEvent::query()->create([
                'actor_user_id' => $actor->id,
                'department' => $department->value,
                'event_key' => 'request.customer_linked',
                'subject_type' => $request::class,
                'subject_id' => $request->getKey(),
                'before_values' => $before,
                'after_values' => [
                    'customer_id' => $customerId,
                    'contact_party' => $request->contact_party->value,
                ],
                'reason' => null,
                'created_at' => now(),
            ]);

            return $request;
        });
    }

    public function setNextFollowUp(User $actor, Department $department, int $requestId, string $nextFollowUpAt): Model
    {
        $this->authorizeDepartment($actor, $department);
        $validated = Validator::make(['next_follow_up_at' => $nextFollowUpAt], [
            'next_follow_up_at' => ['required', 'date', 'after:now'],
        ], [
            'next_follow_up_at.after' => 'يجب أن يكون موعد المتابعة بعد الوقت الحالي.',
        ])->validate();
        $classes = $this->classesFor($department);

        return DB::transaction(function () use ($classes, $requestId, $validated, $department, $actor): Model {
            $request = $classes['request']::query()->lockForUpdate()->findOrFail($requestId);

            if ($request->status !== RequestStatus::Active) {
                throw ValidationException::withMessages(['next_follow_up_at' => 'يُحدد موعد المتابعة للطلب النشط فقط.']);
            }

            $before = $request->next_follow_up_at?->toDateTimeString();
            $request->next_follow_up_at = $validated['next_follow_up_at'];
            $request->save();
            app(WorkflowNotificationService::class)->retireRequestFollowUpReminders($request);
            $this->recordAuditEvent($actor, $department, 'request.follow_up_changed', $request,
                ['next_follow_up_at' => $before],
                ['next_follow_up_at' => $request->next_follow_up_at?->toDateTimeString()],
                null,
            );

            return $request;
        });
    }

    public function changeStage(User $actor, Department $department, int $requestId, string $stage, ?string $notes = null): Model
    {
        $this->authorizeDepartment($actor, $department);
        $classes = $this->classesFor($department);
        $stageEnum = $department === Department::Rental ? RentalRequestStage::class : ResaleRequestStage::class;
        $validated = Validator::make(['stage' => $stage, 'notes' => $notes], [
            'stage' => ['required', Rule::enum($stageEnum)],
            'notes' => ['nullable', 'string', 'max:10000'],
        ])->validate();

        return DB::transaction(function () use ($classes, $requestId, $validated, $department, $actor): Model {
            $request = $classes['request']::query()->lockForUpdate()->findOrFail($requestId);

            if ($request->status !== RequestStatus::Active) {
                throw ValidationException::withMessages(['stage' => 'يمكن تغيير مرحلة الطلب النشط فقط.']);
            }
            if ($request instanceof RentalRequest && ! $request->includesPropertyRental()) {
                throw ValidationException::withMessages(['stage' => 'طلب السيارة فقط لا يستخدم مراحل الإيجار العقاري.']);
            }

            $from = $request->stage->value;
            if ($from === $validated['stage']) {
                return $request;
            }

            $request->stage = $validated['stage'];
            $request->save();
            $this->recordStageChange($department, $request, $from, $validated['stage'], $actor, $validated['notes'] ?? null);

            return $request;
        });
    }

    public function changeCarStage(User $actor, int $requestId, string $stage, ?string $notes = null): RentalRequest
    {
        $department = Department::Rental;
        $this->authorizeDepartment($actor, $department);
        $validated = Validator::make(['car_stage' => $stage, 'notes' => $notes], [
            'car_stage' => ['required', Rule::enum(CarRentalRequestStage::class)],
            'notes' => ['nullable', 'string', 'max:10000'],
        ])->validate();

        return DB::transaction(function () use ($actor, $requestId, $validated, $department): RentalRequest {
            $request = RentalRequest::query()->lockForUpdate()->findOrFail($requestId);
            if (! $request->includesCarRental()) {
                throw ValidationException::withMessages(['car_stage' => 'الطلب لا يتضمن خدمة تأجير سيارة.']);
            }
            if ($request->status !== RequestStatus::Active) {
                throw ValidationException::withMessages(['car_stage' => 'يمكن تغيير مرحلة خدمة السيارة في الطلب النشط فقط.']);
            }

            $from = $request->car_stage?->value;
            if ($from === $validated['car_stage']) {
                return $request;
            }

            $request->car_stage = $validated['car_stage'];
            $request->save();
            $this->recordStageChange($department, $request, $from, $validated['car_stage'], $actor, $validated['notes'] ?? null, 'car_stage');

            return $request;
        });
    }

    public function pause(
        User $actor,
        Department $department,
        int $requestId,
        string $pauseReason,
        string $resumeAt,
        ?string $resumeFollowUpAt = null,
        ?string $notes = null,
    ): Model {
        $this->authorizeDepartment($actor, $department);
        $validated = Validator::make([
            'pause_reason' => $pauseReason,
            'resume_at' => $resumeAt,
            'resume_follow_up_at' => $resumeFollowUpAt,
            'notes' => $notes,
        ], [
            'pause_reason' => ['required', 'string', 'max:10000'],
            'resume_at' => ['required', 'date', 'after:now'],
            'resume_follow_up_at' => ['nullable', 'date', 'after:resume_at'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ], [
            'resume_at.after' => 'يجب أن يكون موعد استئناف الطلب بعد الوقت الحالي.',
            'resume_follow_up_at.after' => 'يجب أن يكون موعد المتابعة بعد موعد استئناف الطلب.',
        ])->validate();
        $classes = $this->classesFor($department);

        return DB::transaction(function () use ($classes, $requestId, $department, $actor, $validated): Model {
            $request = $classes['request']::query()->lockForUpdate()->findOrFail($requestId);

            if ($request->status !== RequestStatus::Active) {
                throw ValidationException::withMessages(['status' => 'يمكن إيقاف الطلب النشط مؤقتًا فقط.']);
            }

            $request->status = RequestStatus::Paused;
            $request->paused_at = now();
            $request->pause_reason = $validated['pause_reason'];
            $request->resume_at = $validated['resume_at'];
            $request->resume_follow_up_at = $validated['resume_follow_up_at'];
            $request->next_follow_up_at = null;
            $request->save();
            $this->recordStatusChange($department, $request, RequestStatus::Active, RequestStatus::Paused, $actor, $validated['notes'] ?? null);
            app(WorkflowNotificationService::class)->notifyRequestPaused($request);

            return $request;
        });
    }

    public function resume(User $actor, Department $department, int $requestId, string $nextFollowUpAt, ?string $notes = null): Model
    {
        $this->authorizeDepartment($actor, $department);
        $validated = Validator::make(['next_follow_up_at' => $nextFollowUpAt, 'notes' => $notes], [
            'next_follow_up_at' => ['required', 'date', 'after:now'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ], [
            'next_follow_up_at.after' => 'يجب أن يكون موعد المتابعة بعد الوقت الحالي.',
        ])->validate();
        $classes = $this->classesFor($department);

        return DB::transaction(function () use ($classes, $requestId, $validated, $department, $actor): Model {
            $request = $classes['request']::query()->lockForUpdate()->findOrFail($requestId);

            if ($request->status !== RequestStatus::Paused) {
                throw ValidationException::withMessages(['status' => 'يمكن استئناف الطلب المتوقف مؤقتًا فقط.']);
            }

            $previousResumeAt = $request->resume_at;
            $request->status = RequestStatus::Active;
            $request->paused_at = null;
            $request->pause_reason = null;
            $request->resume_at = null;
            $request->resume_follow_up_at = null;
            $request->next_follow_up_at = $validated['next_follow_up_at'];
            $request->save();
            $auditEvent = $this->recordStatusChange($department, $request, RequestStatus::Paused, RequestStatus::Active, $actor, $validated['notes'] ?? null);
            app(WorkflowNotificationService::class)->notifyRequestResumed($request, $auditEvent, $previousResumeAt);

            return $request;
        });
    }

    /** @param array{outcome: string, outcome_reason_id?: int|null, outcome_reason_text?: string|null, outcome_notes?: string|null} $data */
    public function close(User $actor, Department $department, int $requestId, array $data): Model
    {
        $this->authorizeDepartment($actor, $department);
        $classes = $this->classesFor($department);
        $validated = Validator::make($data, [
            'outcome' => ['required', Rule::enum(RequestOutcome::class)],
            'outcome_reason_id' => ['nullable', 'integer', Rule::exists($classes['close_reason']::query()->getModel()->getTable(), 'id')],
            'outcome_reason_text' => ['nullable', 'string', 'max:10000'],
            'outcome_notes' => ['nullable', 'string', 'max:10000'],
        ])->validate();

        $reason = isset($validated['outcome_reason_id'])
            ? $classes['close_reason']::query()->where('is_active', true)->find($validated['outcome_reason_id'])
            : null;

        if (! empty($validated['outcome_reason_id']) && ! $reason) {
            throw ValidationException::withMessages(['outcome_reason_id' => 'تصنيف سبب الإغلاق غير متاح.']);
        }

        if ($validated['outcome'] === RequestOutcome::Unsuccessful->value && ! $reason) {
            throw ValidationException::withMessages(['outcome_reason_id' => 'اختر تصنيف إغلاق للطلب غير الناجح.']);
        }

        $reassignmentClass = $this->reassignmentClassFor($department);

        return DB::transaction(function () use ($classes, $reassignmentClass, $requestId, $validated, $department, $actor, $reason): Model {
            $request = $classes['request']::query()->lockForUpdate()->findOrFail($requestId);
            if ($request->status === RequestStatus::Closed) {
                throw ValidationException::withMessages(['status' => 'الطلب مغلق بالفعل.']);
            }
            if ($reassignmentClass::query()->where('request_id', $requestId)->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages(['status' => 'احسم طلب إعادة التعيين المعلق قبل إغلاق الطلب.']);
            }
            if ($reason?->key === 'car_unavailable' && ! ($request instanceof RentalRequest && $request->includesCarRental())) {
                throw ValidationException::withMessages(['outcome_reason_id' => 'هذا التصنيف مخصص لطلبات تأجير السيارة.']);
            }
            if ($request instanceof RentalRequest && ! $request->includesPropertyRental()
                && in_array($reason?->key, ['area_mismatch', 'no_suitable_unit'], true)) {
                throw ValidationException::withMessages(['outcome_reason_id' => 'اختر تصنيفًا مناسبًا لطلب تأجير السيارة.']);
            }
            if ($request instanceof RentalRequest && $request->includesCarRental()) {
                $terminalCarStages = [CarRentalRequestStage::Rented, CarRentalRequestStage::Unfulfilled];
                if (! in_array($request->car_stage, $terminalCarStages, true)) {
                    throw ValidationException::withMessages(['outcome' => 'حدّث مرحلة خدمة السيارة إلى «تم التأجير» أو «لم يتم التأجير» قبل إغلاق الطلب.']);
                }
                if ($request->service_type === RentalRequestServiceType::Car) {
                    $stageMatchesOutcome = $validated['outcome'] === RequestOutcome::Successful->value
                        ? $request->car_stage === CarRentalRequestStage::Rented
                        : $request->car_stage === CarRentalRequestStage::Unfulfilled;
                    if (! $stageMatchesOutcome) {
                        throw ValidationException::withMessages(['outcome' => 'يجب أن تطابق نتيجة الطلب حالة تأجير السيارة.']);
                    }
                }
            }

            $from = $request->status;
            $request->status = RequestStatus::Closed;
            $request->closed_at = now();
            $request->next_follow_up_at = null;
            $request->outcome = $validated['outcome'];
            $request->outcome_reason_id = $validated['outcome'] === RequestOutcome::Unsuccessful->value
                ? ($validated['outcome_reason_id'] ?? null)
                : null;
            $request->outcome_notes = $validated['outcome_notes'] ?? null;
            $request->pause_reason = null;
            $request->resume_at = null;
            $request->resume_follow_up_at = null;
            $request->save();
            app(CustomerFollowUpService::class)->createForClosedRequest($actor, $department, $request);
            $historyNotes = trim((string) ($validated['outcome_notes'] ?? ''));
            $auditEvent = $this->recordStatusChange($department, $request, $from, RequestStatus::Closed, $actor, $historyNotes !== '' ? $historyNotes : null);
            app(WorkflowNotificationService::class)->notifyRequestClosed($request, $auditEvent);

            return $request;
        });
    }

    /**
     * Atomically close a property request as successful and create its deal.
     *
     * @param  array<string, mixed>  $closeData
     * @param  array<string, mixed>  $dealData
     */
    public function closeWithDeal(User $actor, Department $department, int $requestId, array $closeData, array $dealData): Model
    {
        return DB::transaction(function () use ($actor, $department, $requestId, $closeData, $dealData): Model {
            $request = $this->close($actor, $department, $requestId, [
                ...$closeData,
                'outcome' => RequestOutcome::Successful->value,
            ]);

            if ($request instanceof RentalRequest && ! $request->includesPropertyRental()) {
                throw ValidationException::withMessages(['deal' => 'لا يمكن إنشاء صفقة عقارية من طلب سيارة فقط.']);
            }

            app(DealService::class)->createFromRequest($actor, $department, (int) $request->getKey(), $dealData);

            return $request->fresh(['deal']);
        });
    }

    private function leadSourceNeedsDetails(?Model $source): bool
    {
        return $source?->type === LeadSourceType::Other || (bool) ($source?->requires_details ?? false);
    }

    private function authorizeDepartment(User $actor, Department $department): void
    {
        if (! $actor->canWorkInDepartment($department)) {
            throw new AuthorizationException('لا تملك صلاحية الوصول إلى هذا القسم.');
        }
    }

    /** @return array{request: class-string<Model>, customer: class-string<Model>, broker: class-string<Model>, area_table: string, lead_source: class-string<Model>, close_reason: class-string<Model>} */
    private function classesFor(Department $department): array
    {
        return match ($department) {
            Department::Rental => [
                'request' => RentalRequest::class,
                'customer' => RentalCustomer::class,
                'broker' => RentalBroker::class,
                'area_table' => 'rental_areas',
                'area' => RentalArea::class,
                'lead_source' => RentalLeadSource::class,
                'close_reason' => RentalRequestCloseReason::class,
            ],
            Department::Resale => [
                'request' => ResaleRequest::class,
                'customer' => ResaleCustomer::class,
                'broker' => ResaleBroker::class,
                'area_table' => 'resale_areas',
                'area' => ResaleArea::class,
                'lead_source' => ResaleLeadSource::class,
                'close_reason' => ResaleRequestCloseReason::class,
            ],
        };
    }

    private function recordStageChange(Department $department, Model $request, ?string $from, string $to, User $actor, ?string $notes = null, string $field = 'stage'): void
    {
        DB::table($department === Department::Rental ? 'rental_request_stage_histories' : 'resale_request_stage_histories')->insert([
            'request_id' => $request->getKey(),
            'from_stage' => $from,
            'to_stage' => $to,
            'changed_by' => $actor->id,
            'notes' => $notes,
            'created_at' => now(),
        ]);
        $auditEvent = $this->recordAuditEvent($actor, $department, $field === 'car_stage' ? 'request.car_stage_changed' : 'request.stage_changed', $request,
            [$field => $from], [$field => $to], $notes);
        app(WorkflowNotificationService::class)->notifyRequestAction($request, $actor, $field === 'car_stage' ? 'تغيير مرحلة خدمة السيارة' : 'تغيير مرحلة الطلب', $auditEvent, [$field => $to]);
    }

    private function recordStatusChange(Department $department, Model $request, RequestStatus $from, RequestStatus $to, User $actor, ?string $notes = null): AuditEvent
    {
        DB::table($department === Department::Rental ? 'rental_request_status_histories' : 'resale_request_status_histories')->insert([
            'request_id' => $request->getKey(),
            'from_status' => $from->value,
            'to_status' => $to->value,
            'changed_by' => $actor->id,
            'notes' => $notes,
            'created_at' => now(),
        ]);

        return $this->recordAuditEvent($actor, $department, 'request.status_changed', $request,
            ['status' => $from->value],
            ['status' => $to->value, ...($to === RequestStatus::Closed ? ['outcome' => $request->outcome?->value] : [])],
            null,
        );
    }

    private function reassignmentClassFor(Department $department): string
    {
        return match ($department) {
            Department::Rental => RentalRequestReassignment::class,
            Department::Resale => ResaleRequestReassignment::class,
        };
    }

    /** @param array<string, mixed>|null $before @param array<string, mixed> $after */
    private function recordAuditEvent(
        User $actor,
        Department $department,
        string $eventKey,
        Model $request,
        ?array $before,
        array $after,
        ?string $reason,
    ): AuditEvent {
        return AuditEvent::query()->create([
            'actor_user_id' => $actor->id,
            'department' => $department->value,
            'event_key' => $eventKey,
            'subject_type' => $request::class,
            'subject_id' => $request->getKey(),
            'before_values' => $before,
            'after_values' => $after,
            'reason' => $reason,
            'created_at' => now(),
        ]);
    }

    /** @param array<string, mixed>|null $values @return array<string, mixed>|null */
    private function auditSnapshot(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        foreach (['notes', 'other_requirements', 'outcome_reason_text', 'outcome_notes', 'lead_source_other', 'lead_source_referrer_name', 'unit_type_other', 'finishing_other', 'car_type_preference'] as $field) {
            if (array_key_exists($field, $values) && filled($values[$field])) {
                $values[$field] = '[تغير النص؛ المحتوى محفوظ في سجل الطلب]';
            }
        }

        return $values;
    }

    private function normalizeAuditComparisonValue(string $key, mixed $value): mixed
    {
        if ($value instanceof \BackedEnum) {
            return $value->value;
        }

        if ($value === null) {
            return null;
        }

        if (in_array($key, ['car_pickup_date', 'car_return_date'], true)) {
            return $value instanceof \DateTimeInterface
                ? $value->format('Y-m-d')
                : substr((string) $value, 0, 10);
        }

        if (in_array($key, ['budget_declared', 'budget_targeted', 'car_budget_declared', 'car_budget_targeted'], true)
            && is_numeric($value)) {
            return number_format((float) $value, 2, '.', '');
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        return is_scalar($value) ? (string) $value : $value;
    }
}
