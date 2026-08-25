<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerServiceRequest;
use App\Services\CustomerSupportService;

class CustomerServiceController extends Controller
{
    public function __construct(private CustomerSupportService $service) {}

    public function sendMessage(CustomerServiceRequest $request)
    {
        $validated = $request->validated();
        $this->service->sendMessage($validated['message']);
        return api_success();
    }

    public function getUserMessages()
    {
        $chatMessages = $this->service->getUserChat();
        return api_success(['chat' => $chatMessages]);
    }
}
