<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactUsRequest;
use App\Models\ContactUs;

class ContactUsController extends Controller
{
    public function send(ContactUsRequest $request){
        ContactUs::create($request->all());
        return api_success();
    }
}
