<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HrServiceResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'package' => [
                'id'   => $this->id,
                'key'  => $this->key,
                'name' => $this->name,
                'img'  => $this->img,
            ],

            'services' => $this->hrServices()
                ->active()
                ->get()
                ->map(function ($service) {
                    return [
                        'id'               => $service->id,
                        'img'              => $service->img,
                        'name'             => $service->name,
                        'description'      => $service->description,
                        'type'             => 'hr_service',
                    ];
                }),
        ];
    }

}
