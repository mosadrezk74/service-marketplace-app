<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'service_type' => 'required|in:paid_service,subscription_service,hr_service',
            'service_id'   => 'required|integer',
        ];
    }
    public function messages(): array
    {
        return [
            'service_type.required' => __('The service type field is required.'),
            'service_type.in'       => __('The service type must be either paid_service or subscription_service.'),
            'service_id.required'   => __('The service ID field is required.'),
            'service_id.integer'    => __('The service ID must be an integer.'),
        ];
    }

}
