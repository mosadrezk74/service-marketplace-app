<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AppSettingService;
use Illuminate\Support\Facades\Auth;

class AppSettingController extends Controller
{
    public function __construct(private AppSettingService $service) {}

    public function toggleIsNotify()
    {
        $user = Auth::user();
        $this->service->toggleIsNotify($user);
        return api_success();
    }
}
