<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactUsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true ;
    }


   public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => __('validation.required', ['attribute' => __('validation.attributes.name')]),
            'name.string'      => __('validation.string', ['attribute' => __('validation.attributes.name')]),
            'name.max'         => __('validation.max.string', ['attribute' => __('validation.attributes.name'), 'max' => 255]),

            'email.required'   => __('validation.required', ['attribute' => __('validation.attributes.email')]),
            'email.email'      => __('validation.email', ['attribute' => __('validation.attributes.email')]),
            'email.max'        => __('validation.max.string', ['attribute' => __('validation.attributes.email'), 'max' => 255]),

            'message.required' => __('validation.required', ['attribute' => __('validation.attributes.message')]),
            'message.string'   => __('validation.string', ['attribute' => __('validation.attributes.message')]),
            'message.max'      => __('validation.max.string', ['attribute' => __('validation.attributes.message'), 'max' => 1000]),
        ];
    }
}
