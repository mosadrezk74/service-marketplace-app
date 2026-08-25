<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'img' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'first_name' => ['sometimes', 'string', 'max:25', 'min:2'],
            'last_name'  => ['sometimes', 'string', 'max:25', 'min:2'],
            'email'      => [
                'sometimes',
                'email:filter,dns,spoof',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'phone'      => [
                'sometimes',
                'numeric',
                'regex:/^\d{6,15}$/',
                Rule::unique('users', 'phone')->ignore($userId),
            ],
            'address'    => ['sometimes', 'string', 'max:255'],
            'activity'   => ['sometimes', 'string', 'max:255'],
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
            'email.unique' => __('validation.unique', [
                'attribute' => __('validation.attributes.email')
            ]),
            'phone.unique' => __('validation.unique', [
                'attribute' => __('validation.attributes.phone')
            ]),

        ];
    }
}
