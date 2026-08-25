<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaidServiceResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'package' => [
                'id'   => $this->id,
                'key'  => $this->key,
                'name' => $this->name,
                'img'  => $this->img,
            ],

            'services' => $this->paidServices()
                ->active()
                ->get()
                ->map(function ($service) {
                    return [
                        'id'          => $service->id,
                        'img'         => $service->img,
                        'name'        => $service->name,
                        'description' => $service->description,
                        'price'       => $service->price,
                        'type'        => 'paid_service',
                    ];
                }),
        ];
    }
}
