<div class="space-y-4 text-sm">
    <div class="grid grid-cols-1 gap-3 rounded-lg border border-gray-200 p-4 sm:grid-cols-2 dark:border-gray-700">
        <div>
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">العملية</span>
            <p class="mt-0.5 font-semibold text-gray-900 dark:text-white">{{ $eventLabel }}</p>
        </div>
        <div>
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">السجل</span>
            <p class="mt-0.5 font-semibold text-gray-900 dark:text-white">{{ $subjectDisplay }}</p>
        </div>
        <div>
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">المنفذ</span>
            <p class="mt-0.5 text-gray-900 dark:text-white">{{ $record->actor?->name ?? 'النظام' }}</p>
        </div>
        <div>
            <span class="text-xs font-medium text-gray-500 dark:text-gray-400">التوقيت</span>
            <p class="mt-0.5 text-gray-900 dark:text-white">{!! $timestampHtml !!}</p>
        </div>
        @if (filled($record->reason))
            <div class="sm:col-span-2">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">السبب</span>
                <p class="mt-0.5 whitespace-pre-line text-gray-900 dark:text-white">{{ $record->reason }}</p>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <section class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
            <h4 class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">قبل التعديل</h4>
            @if ($beforeEntries !== [])
                <dl class="space-y-2">
                    @foreach ($beforeEntries as $entry)
                        <div class="flex flex-col border-b border-gray-100 pb-1.5 last:border-b-0 last:pb-0 dark:border-gray-800">
                            <dt class="text-xs text-gray-500 dark:text-gray-400">{{ $entry['label'] }}</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $entry['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            @else
                <p class="text-gray-500 dark:text-gray-400">—</p>
            @endif
        </section>

        <section class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
            <h4 class="mb-2 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">بعد التعديل</h4>
            @if ($afterEntries !== [])
                <dl class="space-y-2">
                    @foreach ($afterEntries as $entry)
                        <div class="flex flex-col border-b border-gray-100 pb-1.5 last:border-b-0 last:pb-0 dark:border-gray-800">
                            <dt class="text-xs text-gray-500 dark:text-gray-400">{{ $entry['label'] }}</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $entry['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            @else
                <p class="text-gray-500 dark:text-gray-400">—</p>
            @endif
        </section>
    </div>
</div>
