<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Support\Collection;

class OrderRepository
{
    public function getUserOrders(int $userId): Collection
    {
        return Order::with('serviceable')
            ->where('user_id', $userId)
            ->latest()
            ->get();
    }

    public function existsOrderNumber(string $orderNumber): bool
    {
        return Order::where('order_number', $orderNumber)->exists();
    }

    public function create(array $data): Order
    {
        return Order::create($data);
    }
}
