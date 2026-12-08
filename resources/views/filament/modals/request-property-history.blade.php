@php
    $department = $record instanceof \App\Models\RentalRequest
        ? \App\Enums\Department::Rental
        : \App\Enums\Department::Resale;
@endphp
<div class="space-y-6 text-sm">
    <section>
        <h3 class="mb-3 text-base font-semibold">الترشيحات المسجلة</h3>
        @forelse ($record->recommendations()->with(['inspections.linkedBroker', 'creator'])->latest()->get() as $recommendation)
            @php
                $recCode = \App\Support\RecordCode::recommendation($department, $recommendation->getKey());
            @endphp
            <article class="mb-3 rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($recCode)
                            <span class="fi-badge fi-size-sm fi-color-primary font-mono" dir="ltr">{{ $recCode }}</span>
                        @endif
                        <strong>
                            {{ $recommendation->unit_code ? "كود {$recommendation->unit_code}" : ($recommendation->listing_code ? "إعلان {$recommendation->listing_code}" : 'وحدة مرشحة') }}
                            @if ($recommendation->unit_type) — {{ $recommendation->unit_type }} @endif
                        </strong>
                    </div>
                    <span class="rounded bg-gray-100 px-2 py-1 text-xs font-medium dark:bg-gray-800">
                        {{ ['proposed' => 'مقترحة', 'shared' => 'أُرسلت للعميل', 'selected' => 'اختارها العميل', 'rejected' => 'رفضها العميل', 'withdrawn' => 'سُحبت'][$recommendation->status] ?? $recommendation->status }}
                    </span>
                </div>
                <p class="mt-2 text-gray-600 dark:text-gray-300">
                    {{ $recommendation->location_description ?: 'لا يوجد وصف للموقع' }}
                    @if ($recommendation->unit_area) · {{ number_format((float) $recommendation->unit_area, 2) }} م² @endif
                    @if ($recommendation->asking_price) · <bdi dir="ltr" class="bidi-isolate">{{ number_format((float) $recommendation->asking_price, 2) }} {{ $recommendation->currency }}</bdi> @endif
                    @if ($recommendation->listing_code) · كود الإعلان: <span dir="ltr">{{ $recommendation->listing_code }}</span> @endif
                </p>
                @if ($recommendation->notes)<p class="mt-2 whitespace-pre-line">{{ $recommendation->notes }}</p>@endif
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    أُضيف بواسطة: {{ $recommendation->creator?->name ?? '—' }}
                    @if ($recommendation->created_at) · <bdi dir="ltr" class="bidi-isolate">{{ app(\App\Support\DateTimePresenter::class)->formatDateTime($recommendation->created_at) }}</bdi> @endif
                </p>

                @if ($recommendation->inspections->isNotEmpty())
                    <div class="mt-3 border-t border-gray-200 pt-3 dark:border-gray-700">
                        <strong>فحص الشقة</strong>
                        @foreach ($recommendation->inspections->sortByDesc('inspected_at') as $inspection)
                            <p class="mt-1"><bdi dir="ltr" class="bidi-isolate">{{ app(\App\Support\DateTimePresenter::class)->formatDateTime($inspection->inspected_at) }}</bdi> — {{ $inspection->field_representative_name }} — {{ ['matches' => 'مطابقة للصور', 'partly_matches' => 'مطابقة جزئيًا', 'does_not_match' => 'غير مطابقة'][$inspection->photo_match] ?? $inspection->photo_match }}</p>
                            @if ($inspection->contact_name || $inspection->contact_phone_e164)
                                <p class="text-gray-600 dark:text-gray-300">
                                    جهة التواصل: {{ ['owner' => 'مالك الوحدة', 'broker' => 'وسيط'][$inspection->contact_role] ?? '' }}
                                    @if ($inspection->contact_name) — {{ $inspection->contact_name }} @endif
                                    @if ($inspection->contact_phone_e164) — <bdi dir="ltr" class="bidi-isolate">{{ $inspection->contact_phone_e164 }}</bdi> @endif
                                </p>
                            @endif
                            @if ($inspection->linkedBroker)<p class="text-gray-600 dark:text-gray-300">وسيط الطلب المرتبط: {{ $inspection->linkedBroker->name }}</p>@endif
                            @if ($inspection->observed_defects)<p class="text-gray-600 dark:text-gray-300">عيوب سابقة: {{ $inspection->observed_defects }}</p>@endif
                            @if ($inspection->notes)<p class="text-gray-600 dark:text-gray-300">ملاحظات الفحص: {{ $inspection->notes }}</p>@endif
                        @endforeach
                    </div>
                @else
                    <p class="mt-3 text-warning-600 dark:text-warning-400">لم يُسجل فحص الشقة بعد.</p>
                @endif
            </article>
        @empty
            <p class="text-gray-500 dark:text-gray-400">لا توجد ترشيحات مسجلة لهذا الطلب.</p>
        @endforelse

        @php
            $standaloneInspections = $record->fieldInspections()->with('linkedBroker')->whereNull('recommendation_id')->latest('inspected_at')->get();
        @endphp
        @if ($standaloneInspections->isNotEmpty())
            <div class="mt-4 rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                <strong>فحوصات شقق بدون ترشيح مرتبط</strong>
                @foreach ($standaloneInspections as $inspection)
                    <p class="mt-1"><bdi dir="ltr" class="bidi-isolate">{{ app(\App\Support\DateTimePresenter::class)->formatDateTime($inspection->inspected_at) }}</bdi> — {{ $inspection->field_representative_name }} — {{ ['matches' => 'مطابقة للصور', 'partly_matches' => 'مطابقة جزئيًا', 'does_not_match' => 'غير مطابقة'][$inspection->photo_match] ?? $inspection->photo_match }}</p>
                    @if ($inspection->contact_name || $inspection->contact_phone_e164)
                        <p class="text-gray-600 dark:text-gray-300">
                            جهة التواصل: {{ ['owner' => 'مالك الوحدة', 'broker' => 'وسيط'][$inspection->contact_role] ?? '' }}
                            @if ($inspection->contact_name) — {{ $inspection->contact_name }} @endif
                            @if ($inspection->contact_phone_e164) — <bdi dir="ltr" class="bidi-isolate">{{ $inspection->contact_phone_e164 }}</bdi> @endif
                        </p>
                    @endif
                    @if ($inspection->linkedBroker)<p class="text-gray-600 dark:text-gray-300">وسيط الطلب المرتبط: {{ $inspection->linkedBroker->name }}</p>@endif
                    @if ($inspection->notes)<p class="text-gray-600 dark:text-gray-300">ملاحظات الفحص: {{ $inspection->notes }}</p>@endif
                @endforeach
            </div>
        @endif
    </section>

    <section>
        <h3 class="mb-3 text-base font-semibold">معاينات العميل</h3>
        @forelse ($record->viewings()->with('recommendation')->orderByDesc('id')->get() as $viewing)
            <article class="mb-2 rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                <strong>
                    @if ($viewing->scheduled_at)
                        <bdi dir="ltr" class="bidi-isolate">{{ app(\App\Support\DateTimePresenter::class)->formatDateTime($viewing->scheduled_at) }}</bdi>
                    @else
                        موعد غير محدد
                    @endif
                </strong>
                — {{ $viewing->appointment_status->label() }}
                @if ($viewing->recommendation) — {{ \App\Filament\Support\SectionRequestResource::recommendationLabel($viewing->recommendation, $department) }} @endif
                @if ($viewing->field_representative_name) — المندوب: {{ $viewing->field_representative_name }} @endif
                @php
                    $resultLabels = $record instanceof \App\Models\RentalRequest
                        ? [
                            'reserved' => 'حجز',
                            'unsuitable' => 'غير مناسبة',
                            'other_apartment_viewing' => 'يرغب بمعاينة شقة أخرى',
                            'rented_same_unit' => 'تم التأجير',
                            'awaiting_customer_reply' => 'انتظار الرد',
                            'interested' => 'مهتم',
                            'not_interested' => 'غير مهتم',
                            'second_viewing' => 'يرغب بمعاينة أخرى',
                            'negotiating' => 'بدأ التفاوض',
                        ]
                        : [
                            'interested' => 'يفكر ويدرس المكان والخدمات',
                            'negotiating' => 'التفاوض في السعر',
                            'second_viewing' => 'معاينة مرة أخرى',
                            'not_interested' => 'محتاج شقة أخرى',
                        ];
                @endphp
                @if ($viewing->appointment_status === \App\Enums\ViewingAppointmentStatus::Completed)
                    <p class="mt-1">النتيجة: {{ $resultLabels[$viewing->result] ?? 'لم تُسجل بعد' }}</p>
                    @if ($viewing->customer_feedback)<p class="mt-1">رأي العميل: {{ $viewing->customer_feedback }}</p>@endif
                    @if ($viewing->rejection_reason)<p class="mt-1">{{ $viewing->result === 'unsuitable' ? 'سبب عدم المناسبة' : 'سبب الحاجة لشقة أخرى' }}: {{ $viewing->rejection_reason }}</p>@endif
                @endif
                @if ($viewing->appointment_status === \App\Enums\ViewingAppointmentStatus::Cancelled && $viewing->cancellation_reason)
                    <p class="mt-1 text-danger-600 dark:text-danger-400">سبب الإلغاء: {{ $viewing->cancellation_reason }}</p>
                @endif
                @if ($viewing->rescheduled_from_id)
                    <p class="mt-1 text-gray-600 dark:text-gray-300">محاولة جديدة بدل المعاينة السابقة رقم {{ $viewing->rescheduled_from_id }}</p>
                @endif
            </article>
        @empty
            <p class="text-gray-500">لا توجد معاينات مسجلة لهذا الطلب.</p>
        @endforelse
    </section>
</div>
