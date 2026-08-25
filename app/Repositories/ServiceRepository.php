<?php

namespace App\Repositories;

use App\Models\HumanResourceService;
use App\Models\PaidService;
use App\Models\SubscriptionService;
use Illuminate\Database\Eloquent\Model;

class ServiceRepository
{
    public function resolveClass(string $serviceType): ?string
    {
        return match ($serviceType) {
            'paid_service' => PaidService::class,
            'subscription_service' => SubscriptionService::class,
            'hr_service' => HumanResourceService::class,
            default => null,
        };
    }

    public function find(string $serviceType, int $id): ?Model
    {
        $class = $this->resolveClass($serviceType);
        if (!$class) {
            return null;
        }
        return $class::find($id);
    }
}
