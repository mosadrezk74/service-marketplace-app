<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HrServiceResource;
use App\Models\Package;
use Illuminate\Http\Request;

class HrController extends Controller
{
    public function index(Request $request)
    {
        $key = $request->get('key');

        $package = Package::where('key', $key)
            ->with('hrServices')
            ->first();

        if (! $package) {
            return api_error(__('messages.not_found'));
        }

        return api_success(new HrServiceResource($package));

    }
}
