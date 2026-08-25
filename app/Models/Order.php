<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'serviceable_id',
        'serviceable_type',
        'order_number',
        'status',
        'final_price',
        'payment_link',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function serviceable()
    {
        return $this->morphTo();
    }
}
