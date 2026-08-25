<?php

namespace App\Filament\Resources\CustomerServiceMessageResource\Pages;

use App\Filament\Resources\CustomerServiceMessageResource;
use App\Models\CustomerService;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListCustomerServiceMessages extends ListRecords
{
    protected static string $resource = CustomerServiceMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // يمكن إضافة أي actions إضافية هنا
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(__('customer_service.all_messages'))
                ->icon('heroicon-o-chat-bubble-left-right')
                ->badge(CustomerService::count()),

            'pending' => Tab::make(__('customer_service.pending_messages'))
                ->icon('heroicon-o-clock')
                ->badge(CustomerService::where('status', 'pending')->count())
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'pending')),

            'in_progress' => Tab::make(__('customer_service.in_progress_messages'))
                ->icon('heroicon-o-cog')
                ->badge(CustomerService::where('status', 'in_progress')->count())
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'in_progress')),

            'resolved' => Tab::make(__('customer_service.resolved_messages'))
                ->icon('heroicon-o-check-circle')
                ->badge(CustomerService::where('status', 'resolved')->count())
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'resolved')),

            'refused' => Tab::make(__('customer_service.refused_messages'))
                ->icon('heroicon-o-x-circle')
                ->badge(CustomerService::where('status', 'refused')->count())
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'refused')),
        ];
    }
}
