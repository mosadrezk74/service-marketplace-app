<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->getTranslations('name'),
            'description' => $this->getTranslations('description'),
            'price' => $this->price,
            'image_url' => $this->image_url,
            'duration' => $this->duration ?? null,
            'period_type' => $this->period_type ?? null,
            'type' => $this->resource instanceof \App\Models\PaidService ? 'paid' : 'subscription',
        ];
    }
}
