<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'serviceable_id',
        'serviceable_type',
        'amount',
        'status',
        'merchant_order_id',
        'order_id',
        'transaction_id',
        'response',
    ];

    protected $casts = [
        'response' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function serviceable()
    {
        return $this->morphTo();
    }

    public function userPayments()
    {
        return $this->hasMany(UserPayment::class);
    }
}
