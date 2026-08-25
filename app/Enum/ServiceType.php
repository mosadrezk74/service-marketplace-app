<?php

namespace App\Enum;

enum ServiceType: string
{
    case SUBSCRIPTION = 'subscription';
    case LISTING = 'listing';

    public function label(): string
    {
        return match($this) {
            self::SUBSCRIPTION => 'اشتراك ثابت',
            self::LISTING => 'بدون اشتراك',
        };
    }

    public function isSubscription(): bool
    {
        return $this === self::SUBSCRIPTION;
    }

    public function isListing(): bool
    {
        return $this === self::LISTING;
    }
}
