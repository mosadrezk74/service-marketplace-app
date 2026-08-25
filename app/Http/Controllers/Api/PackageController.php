<?php

namespace App\Http\Controllers\Api;

use App\Filament\Resources\ProjectSaleResource;
use App\Http\Controllers\Controller;
use App\Http\Resources\PackageResource;
use App\Models\Package;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AccountingServiceController;
use App\Http\Resources\ServiceResource;

class PackageController extends Controller
{
    public function index()
    {
        $packages=Package::all();
        return api_success(
            [
                'packages'=>PackageResource::collection($packages),
            ]
        );
    }
}
