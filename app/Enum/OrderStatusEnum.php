<?php

namespace App\Enum;

enum OrderStatusEnum : string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case CANCELLED = 'cancelled';
    case COMPLETED = 'completed';
    case RECEIVED = 'received';
    case UNDER_REVIEW = 'under_review';


    public function label(): string
    {
        return __("orders.status.{$this->value}");
    }
}
