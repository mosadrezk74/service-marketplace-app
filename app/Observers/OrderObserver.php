<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\Admin;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;

class OrderObserver
{
    public function created(Order $order): void
    {
        $admins = Admin::all();

        foreach ($admins as $admin) {
            Notification::make()
                ->title(__('order.new_order_received'))
                ->body(__('order.new_order_body', [
                    'order_number' => $order->order_number,
                    'user' => $order->user?->first_name . ' ' . $order->user?->last_name,
                ]))
                ->icon('heroicon-o-shopping-cart')
                ->iconColor('warning')
                ->actions([
                    Action::make('view')
                        ->label(__('order.view_order'))
                        ->url(route('filament.admin.resources.pending-orders.index'))
                        ->button(),
                ])
                ->sendToDatabase($admin);
        }
    }
}
