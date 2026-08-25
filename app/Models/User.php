<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'password',
        'img',
        'address',
        'activity',
        'lang',
        'is_verified_email',
        'role',
        'firebase_uid',
        'last_active_at',
        'is_notify'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_active_at'    => 'datetime',
            'is_verified_email' => 'boolean',
            'is_notify' => 'boolean',
            'password'          => 'hashed',
        ];
    }

    public function devices()
    {
        return $this->hasMany(UserDevice::class);
    }

    public function getImgAttribute($value): string
    {
        if ($value) {
            return asset("storage/$value");
        }
        return asset('images/default_profile.png');
    }



    public function getAddressAttribute($value): string
    {
        return $value ?: 'لم يتم تحديد العنوان';
    }

    public function getActivityAttribute($value): string
    {
        return $value ?: 'خدمات';
    }
    public function getNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function userPayments()
    {
        return $this->hasMany(UserPayment::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

}
