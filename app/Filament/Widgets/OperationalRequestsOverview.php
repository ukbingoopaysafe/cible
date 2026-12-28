<?php

namespace App\Filament\Widgets;

use App\Enums\Department;
use App\Enums\RequestStatus;
use App\Filament\Resources\RentalCustomerFollowUps\RentalCustomerFollowUpResource;
use App\Filament\Resources\RentalCustomers\RentalCustomerResource;
use App\Filament\Resources\RentalRequests\RentalRequestResource;
use App\Filament\Resources\ResaleCustomerFollowUps\ResaleCustomerFollowUpResource;
use App\Filament\Resources\ResaleRequests\ResaleRequestResource;
use App\Models\RentalCustomerFollowUp;
use App\Models\RentalRequest;
use App\Models\ResaleCustomerFollowUp;
use App\Models\ResaleRequest;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OperationalRequestsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = -2;

    protected int|string|array $columnSpan = 'full';

    protected int|array|null $columns = [
        'default' => 1,
        'sm' => 2,
        'md' => 2,
        'lg' => 3,
        'xl' => 4,
    ];

    public static function canView(): bool
    {
        return auth()->user() instanceof User;
    }

    protected function getHeading(): ?string
    {
        return 'ملخص الطلبات';
    }

    protected function getDescription(): ?string
    {
        return null;
    }

    /** @return array<Stat> */
    protected function getStats(): array
    {
        $actor = auth()->user();
        if (! $actor instanceof User) {
            return [];
        }

        $stats = [];
        foreach (Department::cases() as $department) {
            if (! $actor->canWorkInDepartment($department)) {
                continue;
            }

            $requestClass = $department === Department::Rental ? RentalRequest::class : ResaleRequest::class;
            $requestResource = $department === Department::Rental ? RentalRequestResource::class : ResaleRequestResource::class;
            $customerFollowUpClass = $department === Department::Rental ? RentalCustomerFollowUp::class : ResaleCustomerFollowUp::class;
            $customerFollowUpResource = $department === Department::Rental ? RentalCustomerFollowUpResource::class : ResaleCustomerFollowUpResource::class;
            $baseQuery = $requestClass::query();
            $activeQuery = (clone $baseQuery)->where('status', RequestStatus::Active->value);
            $now = now();

            if ($department === Department::Rental) {
                $stats[] = Stat::make('الإيجار • إجمالي الطلبات', (clone $baseQuery)->count())
                    ->icon('heroicon-o-clipboard-document-list')
                    ->color('primary')
                    ->extraAttributes(['data-stat-tone' => 'primary'])
                    ->description('كل سجل خدمة يُحسب كطلب مستقل.')
                    ->url($requestResource::getUrl());
                $stats[] = Stat::make('الإيجار • عملاء فريدون', (clone $baseQuery)->whereNotNull('customer_id')->distinct()->count('customer_id'))
                    ->icon('heroicon-o-users')
                    ->color('info')
                    ->extraAttributes(['data-stat-tone' => 'info'])
                    ->description('يُحسب ملف العميل مرة واحدة مهما تعددت طلباته.')
                    ->url(RentalCustomerResource::getUrl());
            }

            $stats[] = Stat::make($department->label().' • طلبات نشطة', (clone $activeQuery)->count())
                ->icon('heroicon-o-bolt')
                ->color('primary')
                ->extraAttributes(['data-stat-tone' => 'primary'])
                ->url($requestResource::getUrl().'?filters[status][value]='.RequestStatus::Active->value);
            $stats[] = Stat::make($department->label().' • متابعات متأخرة', (clone $activeQuery)->where('next_follow_up_at', '<', $now)->count())
                ->icon('heroicon-o-exclamation-triangle')
                ->color('danger')
                ->extraAttributes(['data-stat-tone' => 'danger'])
                ->url($requestResource::getUrl().'?filters[follow_up_window][value]=overdue');
            $stats[] = Stat::make($department->label().' • متابعات اليوم', (clone $activeQuery)->whereBetween('next_follow_up_at', [$now, $now->copy()->endOfDay()])->count())
                ->icon('heroicon-o-clock')
                ->color('warning')
                ->extraAttributes(['data-stat-tone' => 'warning'])
                ->url($requestResource::getUrl().'?filters[follow_up_window][value]=today');
            $stats[] = Stat::make($department->label().' • بانتظار ربط عميل', (clone $activeQuery)->whereNull('customer_id')->count())
                ->icon('heroicon-o-user-plus')
                ->color('info')
                ->extraAttributes(['data-stat-tone' => 'info'])
                ->url($requestResource::getUrl().'?filters[status][value]='.RequestStatus::Active->value.'&filters[customer_link][value]=unlinked');
            $stats[] = Stat::make($department->label().' • متوقفة مؤقتًا', (clone $baseQuery)->where('status', RequestStatus::Paused->value)->count())
                ->icon('heroicon-o-pause-circle')
                ->color('gray')
                ->extraAttributes(['data-stat-tone' => 'gray'])
                ->url($requestResource::getUrl().'?filters[status][value]='.RequestStatus::Paused->value);
            $customerFollowUpQuery = $customerFollowUpClass::query()
                ->whereNotNull('category')
                ->where(fn ($query) => $query
                    ->whereNull('legacy_customer_id')
                    ->orWhereDoesntHave('customer.requests'));
            $stats[] = Stat::make($department->label().' • متابعة العميل (متأخرة)', (clone $customerFollowUpQuery)->where('next_follow_up_at', '<', $now)->count())
                ->icon('heroicon-o-bell-alert')
                ->color('danger')
                ->extraAttributes(['data-stat-tone' => 'danger'])
                ->url($customerFollowUpResource::getUrl().'?filters[urgency][value]=overdue');
            $stats[] = Stat::make($department->label().' • متابعة العميل (اليوم)', (clone $customerFollowUpQuery)->whereBetween('next_follow_up_at', [$now, $now->copy()->endOfDay()])->count())
                ->icon('heroicon-o-calendar-days')
                ->color('warning')
                ->extraAttributes(['data-stat-tone' => 'warning'])
                ->url($customerFollowUpResource::getUrl().'?filters[urgency][value]=today');
        }

        return $stats;
    }
}
