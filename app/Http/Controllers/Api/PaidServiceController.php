<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaidServiceResource;
use App\Models\Package;
use Illuminate\Http\Request;

class PaidServiceController extends Controller
{
    public function index(Request $request)
    {
        $key = $request->get('key');

        $package = Package::where('key', $key)
            ->with('paidServices')
            ->first();

        if (! $package) {
            return api_error('Package not found');
        }

        return api_success(new PaidServiceResource($package));
    }
}
