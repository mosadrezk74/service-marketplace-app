<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rules\Password;

class RegisterRequest extends ApiBaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:25', 'min:2'],
            'last_name'  => ['required', 'string', 'max:25', 'min:2'],

            'email'      => ['required', 'email:filter,dns,spoof', 'unique:users,email'],
            'phone'      => ['required', 'numeric', 'regex:/^\d{6,15}$/', 'unique:users,phone'],

            'password'   => [
                'required',
                'string',
                'min:6',
                'max:25',
                // لازم يحتوي على حرف كابيتال + رقم + رمز
                'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
            ],

            'device_id'  => ['nullable', 'string'],
            'fcm_token'  => ['nullable', 'string'],
            'platform'   => ['nullable', 'string', 'in:ios,android'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => __('validation.required', [
                'attribute' => __('validation.attributes.first_name')
            ]),
            'last_name.required' => __('validation.required', [
                'attribute' => __('validation.attributes.last_name')
            ]),

            'email.required' => __('validation.required', [
                'attribute' => __('validation.attributes.email')
            ]),
            'email.email' => __('validation.email', [
                'attribute' => __('validation.attributes.email')
            ]),
            'email.unique' => __('validation.unique', [
                'attribute' => __('validation.attributes.email')
            ]),

            'phone.unique' => __('validation.unique', [
                'attribute' => __('validation.attributes.phone')
            ]),

            'password.required' => __('validation.required', [
                'attribute' => __('validation.attributes.password')
            ]),
            'password.string' => __('validation.string', [
                'attribute' => __('validation.attributes.password')
            ]),
            'password.min' => __('validation.min.string', [
                'attribute' => __('validation.attributes.password'),
                'min' => 6
            ]),
        ];
    }
}
