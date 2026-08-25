<?php

namespace App\Services;

use App\Repositories\OrderRepository;
use App\Repositories\ServiceRepository;
use Illuminate\Support\Str;
use App\Models\Order;
use Illuminate\Support\Collection;

class OrderService
{
    public function __construct(
        private OrderRepository $orders,
        private ServiceRepository $services,
    ) {}

    public function getUserOrders(int $userId): Collection
    {
        return $this->orders->getUserOrders($userId);
    }

    public function createOrder(int $userId, string $serviceType, int $serviceId): array
    {
        $serviceClass = $this->services->resolveClass($serviceType);
        if (!$serviceClass) {
            return ['ok' => false, 'message' => __('order.invalid_service_type')];
        }

        $service = $this->services->find($serviceType, $serviceId);
        if (!$service) {
            return ['ok' => false, 'message' => __('order.service_not_found')];
        }

        do {
            $orderNumber = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while ($this->orders->existsOrderNumber($orderNumber));

        $order = $this->orders->create([
            'user_id'          => $userId,
            'serviceable_id'   => $service->id,
            'serviceable_type' => $serviceClass,
            'order_number'     => $orderNumber,
            'status'           => 'pending',
        ]);

        return ['ok' => true, 'order' => $order];
    }
}
