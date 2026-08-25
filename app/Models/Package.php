<?php

namespace App\Models;

use App\Enum\ServiceKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

class Package extends Model
{
    use HasTranslations;

    protected $fillable = [
        'key', 'name', 'description', 'discount', 'img', 'status','type',
    ];


    public $translatable = ['name', 'description'];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
    ];

    public function paidServices()
    {
        return $this->hasMany(PaidService::class);
    }

    public function subscriptionServices()
    {
        return $this->hasMany(SubscriptionService::class);
    }

    public function hrServices()
    {
        return $this->hasMany(HumanResourceService::class);
    }

    public function getImgAttribute($value): string
    {
        return $value ? asset('images/packages/'.$value) : asset('images/default_package.png');
    }

    public function getRouteKeyName()
    {
        return 'key';
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
