<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PackageResource;
use App\Services\ServiceService;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function __construct(private ServiceService $service)
    {
    }

    public function index(Request $request)
    {
        return $this->service->handleIndex($request);
    }

    public function search(Request $request)
    {
        $query = trim($request->input('query'));
        $result = $this->service->search($query);

        if (!$result['ok']) {
            return api_error($result['message']);
        }

        return api_success(PackageResource::collection($result['packages']));
    }
}
