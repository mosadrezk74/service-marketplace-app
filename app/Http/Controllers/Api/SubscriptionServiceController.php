<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubscriptionServiceResource;
use App\Models\Package;
use Illuminate\Http\Request;

class SubscriptionServiceController extends Controller
{
    public function index(Request $request)
    {
        $key = $request->get('key');

        $package = Package::where('key', $key)
            ->with('subscriptionServices')
            ->first();

        if (! $package) {
            return api_error(__('messages.not_found'));
        }

        return api_success(new SubscriptionServiceResource($package));
    }
}
