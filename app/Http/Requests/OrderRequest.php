<?php

namespace App\Http\Requests;

use App\Enum\OrderStatusEnum;
use App\Enum\PeriodOrderEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class OrderRequest extends ApiBaseRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_item_id' => ['required', 'exists:service_items,id'],
            'price'   => ['nullable', 'numeric', 'min:0'],
            'period' => ['nullable', new Enum(PeriodOrderEnum::class)],
            'status'  => ['nullable', new Enum(OrderStatusEnum::class)],
        ];
    }


     public function messages(): array
    {
        return [
            'service_item_id.required' => __('validation.service_item_id_required'),
            'service_item_id.exists'   => __('validation.service_item_id_exists'),
            'price.numeric'            => __('validation.price_numeric'),
            'price.min'                => __('validation.price_min'),
            'period.enum'              => __('validation.period_enum'),
        ];
    }
}
