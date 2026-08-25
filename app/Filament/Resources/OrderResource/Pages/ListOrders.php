<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(__('order.all_orders'))
                ->icon('heroicon-o-rectangle-stack')
                ->badge(fn() => \App\Models\Order::count() ?: null),

            'pending' => Tab::make(__('order.pending_orders'))
                ->icon('heroicon-o-clock')
                ->badgeColor('warning')
                ->badge(fn() => \App\Models\Order::where('status', 'pending')->count() ?: null)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'pending')),

            'in_progress' => Tab::make(__('order.in_progress_orders'))
                ->icon('heroicon-o-arrow-path')
                ->badgeColor('info')
                ->badge(fn() => \App\Models\Order::where('status', 'in_progress')->count() ?: null)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'in_progress')),

            'completed' => Tab::make(__('order.completed_orders'))
                ->icon('heroicon-o-check-circle')
                ->badgeColor('success')
                ->badge(fn() => \App\Models\Order::where('status', 'completed')->count() ?: null)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'completed')),
        ];
    }
}
