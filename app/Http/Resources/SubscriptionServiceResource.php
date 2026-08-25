<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionServiceResource extends JsonResource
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

            'services' => $this->subscriptionServices()
                ->active()
                ->get()
                ->map(function ($service) {
                    return [
                        'id'          => $service->id,
                        'img'         => $service->img,
                        'name'        => $service->name,
                        'description' => $service->description,
                        'sub_title'   => $service->sub_title,
                        'features'    => $service->features,
                        'period_type' => $service->period_type,
                        'type'        => 'subscription_service',
                    ];
                }),
        ];
    }

}
