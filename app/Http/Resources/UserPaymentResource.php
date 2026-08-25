<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserPaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'status' => $this->status,
            'service' => [
                'id' => $this->serviceable_id,
                'type' => class_basename($this->serviceable_type),
                'details' => $this->whenLoaded('serviceable'),
            ],
            'payment' => [
                'id' => $this->payment->id ?? null,
                'status' => $this->payment->status ?? null,
            ],
        ];
    }
}
