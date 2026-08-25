<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;

class OrderController extends Controller
{
    public function __construct(private OrderService $orders) {}

    public function index()
    {
        $orders = $this->orders->getUserOrders(auth()->id());
        return api_success(['orders' => OrderResource::collection($orders)]);
    }

    public function store(StoreServiceRequest $request)
    {
        $validated = $request->validated();

        $result = $this->orders->createOrder(auth()->id(), $validated['service_type'], (int) $validated['service_id']);
        if (!$result['ok']) {
            return api_error($result['message']);
        }
        return api_success(['order' => new OrderResource($result['order'])]);
    }
}
