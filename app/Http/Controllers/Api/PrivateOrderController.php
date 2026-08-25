<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PrivateOrderResource;
use App\Models\PrivateOrder;
use Illuminate\Http\Request;

class PrivateOrderController extends Controller
{
    public function store(Request $request){
        $order = PrivateOrder::create([
            'user_id' => $request->user()->id,
            'contant' => $request->contant
        ]);

        return api_success();
    }
}
