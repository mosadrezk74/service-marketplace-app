<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserPaymentResource;
use App\Models\UserPayment;
use Illuminate\Support\Facades\Log;

class UserPaymentController extends Controller
{
    public function index()
    {
        $payments = UserPayment::with('serviceable', 'payment')
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->get();

        return api_success(UserPaymentResource::collection($payments));
    }
}
