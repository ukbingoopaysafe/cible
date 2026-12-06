<x-filament-widgets::widget>
    <div style="display: flex; flex-direction: column; row-gap: 1.5rem;">
        {{ $this->tabsSchema }}

        <div class="fi-ta">
            <div class="fi-ta-ctn fi-ta-ctn-with-header">
                <div class="fi-ta-main">
                    <div class="fi-ta-header">
                        <div>
                            <h2 class="fi-ta-header-heading">
                                طلبات تغيير المسؤول
                            </h2>
                            <p class="fi-ta-header-description">
                                مراجعة طلبات نقل مسؤولية الطلبات بين موظفي الإيجار والبيع.
                            </p>
                        </div>
                    </div>

                    @if ($this->rows->isEmpty())
                        <div class="fi-ta-empty-state">
                            <div class="fi-ta-empty-state-content">
                                <div class="fi-ta-empty-state-icon-bg">
                                    <x-filament::icon
                                        icon="heroicon-o-x-mark"
                                        class="fi-icon fi-size-lg"
                                    />
                                </div>
                                <h2 class="fi-ta-empty-state-heading">
                                    لا توجد طلبات تغيير مسؤول
                                </h2>
                            </div>
                        </div>
                    @else
                        <div class="fi-ta-content-ctn">
                            <table class="fi-ta-table">
                                <thead>
                                    <tr>
                                        <th class="fi-ta-header-cell">
                                            <span class="fi-ta-header-cell-label">الطلب</span>
                                        </th>
                                        <th class="fi-ta-header-cell">
                                            <span class="fi-ta-header-cell-label">القسم</span>
                                        </th>
                                        <th class="fi-ta-header-cell">
                                            <span class="fi-ta-header-cell-label">العميل</span>
                                        </th>
                                        <th class="fi-ta-header-cell">
                                            <span class="fi-ta-header-cell-label">نقل المسؤولية</span>
                                        </th>
                                        <th class="fi-ta-header-cell">
                                            <span class="fi-ta-header-cell-label">السبب</span>
                                        </th>
                                        <th class="fi-ta-header-cell">
                                            <span class="fi-ta-header-cell-label">الحالة</span>
                                        </th>
                                        <th class="fi-ta-header-cell">
                                            <span class="fi-ta-header-cell-label">التاريخ</span>
                                        </th>
                                        <th class="fi-ta-header-cell"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($this->rows as $row)
                                        <tr class="fi-ta-row">
                                            <td class="fi-ta-cell">
                                                <div class="fi-ta-col-wrp">
                                                    <div class="fi-ta-text font-semibold">
                                                        @if ($row['request_url'])
                                                            <a href="{{ $row['request_url'] }}" class="text-primary-600 hover:underline dark:text-primary-400">
                                                                <span dir="ltr">{{ $row['request_code'] }}</span>
                                                            </a>
                                                        @else
                                                            <span dir="ltr">{{ $row['request_code'] }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fi-ta-cell">
                                                <div class="fi-ta-col-wrp">
                                                    <span class="fi-badge fi-size-sm fi-color-{{ $row['department_value'] === 'rental' ? 'info' : 'warning' }}">
                                                        {{ $row['department_label'] }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="fi-ta-cell">
                                                <div class="fi-ta-col-wrp">
                                                    <div class="fi-ta-text font-medium">
                                                        {{ $row['customer_name'] }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fi-ta-cell">
                                                <div class="fi-ta-col-wrp">
                                                    <div class="fi-ta-text">
                                                        {{ $row['from_user_name'] }} ← <strong>{{ $row['to_user_name'] }}</strong>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fi-ta-cell whitespace-normal max-w-xs">
                                                <div class="fi-ta-col-wrp">
                                                    <div class="fi-ta-text">
                                                        <p class="whitespace-pre-line break-words">{{ $row['reason'] }}</p>
                                                        @if ($row['status'] === 'rejected' && filled($row['decision_reason']))
                                                            <p class="mt-1 text-xs text-danger-600 dark:text-danger-400">سبب الرفض: {{ $row['decision_reason'] }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fi-ta-cell">
                                                <div class="fi-ta-col-wrp">
                                                    @php
                                                        [$statusLabel, $statusColor] = match ($row['status']) {
                                                            'pending' => ['بانتظار الموافقة', 'warning'],
                                                            'approved' => ['معتمد', 'success'],
                                                            'rejected' => ['مرفوض', 'danger'],
                                                            'cancelled' => ['ملغى', 'gray'],
                                                            default => [$row['status'], 'gray'],
                                                        };
                                                    @endphp
                                                    <span class="fi-badge fi-size-sm fi-color-{{ $statusColor }}">{{ $statusLabel }}</span>
                                                </div>
                                            </td>
                                            <td class="fi-ta-cell">
                                                <div class="fi-ta-col-wrp">
                                                    <div class="fi-ta-text">
                                                        <bdi dir="ltr" class="bidi-isolate">{{ $this->formatCreatedAt($row['created_at']) }}</bdi>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="fi-ta-cell">
                                                <div class="fi-ta-actions">
                                                    @if ($row['can_decide'])
                                                        {{ ($this->approveAction)(['department' => $row['department_value'], 'request_id' => $row['request_id']]) }}
                                                        {{ ($this->rejectAction)(['department' => $row['department_value'], 'request_id' => $row['request_id']]) }}
                                                    @elseif ($row['can_cancel'])
                                                        {{ ($this->cancelAction)(['department' => $row['department_value'], 'request_id' => $row['request_id']]) }}
                                                    @else
                                                        <span class="text-gray-400">—</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <x-filament-actions::modals />
</x-filament-widgets::widget>
