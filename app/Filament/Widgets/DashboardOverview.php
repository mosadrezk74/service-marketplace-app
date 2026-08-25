<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Order;
use App\Models\Payment;
use App\Models\CustomerService;
use App\Models\SubscriptionService;
use App\Models\PaidService;
use App\Models\HumanResourceService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class DashboardOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalUsers = Cache::remember('dashboard_total_users', 60, fn() => User::count());
        $newUsers = User::whereMonth('created_at', now()->month)->count();

        $subscriptionServices = SubscriptionService::count();
        $paidServices = PaidService::count();
        $totalServices = $subscriptionServices + $paidServices + HumanResourceService::count();

        $totalMessages = CustomerService::count();
        $pendingMessages = CustomerService::where('status', 'pending')->count();
        $resolvedMessages = CustomerService::where('status', 'resolved')->count();

        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $inProgressOrders = Order::where('status', 'in_progress')->count();
        $completedOrders = Order::where('status', 'completed')->count();

        $totalRevenue = Payment::where('status', 'completed')->sum('amount');

        return [

            Stat::make(__('dashboard.total_orders'), number_format($totalOrders))
                ->description(__('dashboard.total_orders_desc'))
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('primary')
                ->icon('heroicon-o-shopping-cart')
                ->chart($this->getOrdersChart())
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-indigo-500/10 to-indigo-700/10 dark:from-indigo-500/20 dark:to-indigo-700/20 rounded-2xl p-2',
                ]),

            Stat::make(__('dashboard.pending_orders'), number_format($pendingOrders))
                ->description(__('dashboard.pending_orders_desc'))
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->icon('heroicon-o-clock')
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-yellow-500/10 to-yellow-700/10 dark:from-yellow-500/20 dark:to-yellow-700/20 rounded-2xl p-2',
                ]),

            Stat::make(__('dashboard.in_progress_orders'), number_format($inProgressOrders))
                ->description(__('dashboard.in_progress_orders_desc'))
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('info')
                ->icon('heroicon-o-arrow-path')
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-blue-500/10 to-blue-700/10 dark:from-blue-500/20 dark:to-blue-700/20 rounded-2xl p-2',
                ]),

            Stat::make(__('dashboard.completed_orders'), number_format($completedOrders))
                ->description(__('dashboard.completed_orders_desc'))
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-green-500/10 to-green-700/10 dark:from-green-500/20 dark:to-green-700/20 rounded-2xl p-2',
                ]),

            Stat::make(__('dashboard.total_revenue'), number_format($totalRevenue, 2) . ' ' . __('dashboard.currency'))
                ->description(__('dashboard.total_revenue_desc'))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success')
                ->icon('heroicon-o-banknotes')
                ->chart($this->getRevenueChart())
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-emerald-500/10 to-emerald-700/10 dark:from-emerald-500/20 dark:to-emerald-700/20 rounded-2xl p-2',
                ]),

            Stat::make(__('dashboard.services_count'), number_format($totalServices))
                ->description(__('dashboard.services_count_desc'))
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary')
                ->icon('heroicon-o-cube')
                ->chart($this->getMonthlyChart())
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-indigo-500/10 to-indigo-700/10 dark:from-indigo-500/20 dark:to-indigo-700/20 rounded-2xl p-2',
                ]),

            Stat::make(__('dashboard.subscription_services'), number_format($subscriptionServices))
                ->description(__('dashboard.subscription_services_desc'))
                ->descriptionIcon('heroicon-m-clock')
                ->color('info')
                ->icon('heroicon-o-clock')
                ->chart($this->getRevenueChart())
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-cyan-500/10 to-cyan-700/10 dark:from-cyan-500/20 dark:to-cyan-700/20 rounded-2xl p-2',
                ]),

            Stat::make(__('dashboard.paid_services'), number_format($paidServices))
                ->description(__('dashboard.paid_services_desc'))
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success')
                ->icon('heroicon-o-currency-dollar')
                ->chart($this->getOrdersChart())
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-emerald-500/10 to-emerald-700/10 dark:from-emerald-500/20 dark:to-emerald-700/20 rounded-2xl p-2',
                ]),

            Stat::make(__('dashboard.users_count'), number_format($totalUsers))
                ->description(__('dashboard.users_count_desc'))
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->icon('heroicon-o-users')
                ->chart($this->getYearlyChart())
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-blue-500/10 to-blue-700/10 dark:from-blue-500/20 dark:to-blue-700/20 rounded-2xl p-2',
                ]),

            Stat::make(__('dashboard.new_users'), number_format($newUsers))
                ->description(__('dashboard.new_users_desc'))
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('info')
                ->icon('heroicon-o-user-plus')
                ->chart($this->getMonthlyChart())
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-cyan-500/10 to-cyan-700/10 dark:from-cyan-500/20 dark:to-cyan-700/20 rounded-2xl p-2',
                ]),

            Stat::make(__('dashboard.messages_count'), number_format($totalMessages))
                ->description(__('dashboard.messages_count_desc'))
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('purple')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->chart($this->getRevenueChart())
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-purple-500/10 to-purple-700/10 dark:from-purple-500/20 dark:to-purple-700/20 rounded-2xl p-2',
                ]),

            Stat::make(__('dashboard.pending_messages'), number_format($pendingMessages))
                ->description(__('dashboard.pending_messages_desc'))
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->icon('heroicon-o-clock')
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-yellow-500/10 to-yellow-700/10 dark:from-yellow-500/20 dark:to-yellow-700/20 rounded-2xl p-2',
                ]),

            Stat::make(__('dashboard.resolved_messages'), number_format($resolvedMessages))
                ->description(__('dashboard.resolved_messages_desc'))
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-green-500/10 to-green-700/10 dark:from-green-500/20 dark:to-green-700/20 rounded-2xl p-2',
                ]),

            Stat::make(__('dashboard.payments_count'), number_format(Payment::count()))
                ->description(__('dashboard.payments_count_desc'))
                ->descriptionIcon('heroicon-m-credit-card')
                ->color('teal')
                ->icon('heroicon-o-credit-card')
                ->chart($this->getOrdersChart())
                ->extraAttributes([
                    'class' => 'transition transform hover:scale-[1.03] shadow-lg bg-gradient-to-br from-teal-500/10 to-teal-700/10 dark:from-teal-500/20 dark:to-teal-700/20 rounded-2xl p-2',
                ]),
        ];
    }

    private function getRevenueChart(): array
    {
        return [5, 10, 8, 12, 15, 20, 18, 22, 25, 20, 18, 24];
    }

    private function getMonthlyChart(): array
    {
        return [3, 7, 5, 9, 14, 18, 22, 20, 25, 28, 30, 35];
    }

    private function getYearlyChart(): array
    {
        return [10, 15, 20, 25, 30, 35, 40, 45, 50, 55, 60, 65];
    }

    private function getOrdersChart(): array
    {
        return [2, 4, 6, 8, 10, 12, 14, 16, 18, 20, 22, 24];
    }
}
