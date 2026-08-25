<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'serviceable_id',
        'serviceable_type',
        'payment_id',
        'amount',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function serviceable()
    {
        return $this->morphTo();
    }

    public function order()
    {
        return $this->hasOne(Order::class, 'serviceable_id', 'serviceable_id')
            ->where('serviceable_type', $this->serviceable_type)
            ->where('user_id', $this->user_id);
    }
}
