<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Validation\Rules\Password;

class LoginRequest extends ApiBaseRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login'    => 'required|string',
            'password' => [ 'required' , 'string'],

            'device_id'  => ['nullable', 'string'],
            'fcm_token'  => ['nullable', 'string'],
            'platform'   => ['nullable', 'string', 'in:ios,android'],

        ];
    }


     public function messages(): array
    {
        return [
            'login.required'    => __('validation.required', ['attribute' => __('validation.attributes.login')]),
            'login.string'      => __('validation.string', ['attribute' => __('validation.attributes.login')]),

            'password.required' => __('validation.required', ['attribute' => __('validation.attributes.password')]),
            'password.string'   => __('validation.string', ['attribute' => __('validation.attributes.password')]),
            'password.min'      => __('validation.min.string', [
                'attribute' => __('validation.attributes.password'),
                'min' => 6
            ]),
        ];
    }
}
