<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class SocialLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'uid' => 'required|string',
            'device_id' => 'nullable|string',
            'fcm_token' => 'nullable|string',
            'platform' => 'nullable|string|in:ios,android',
        ];
    }
}
