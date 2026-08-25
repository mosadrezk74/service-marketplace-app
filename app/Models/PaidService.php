<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

class PaidService extends Model
{
    use HasTranslations;

    protected $fillable = [
        'package_id',
        'name',
        'description',
        'image',
        'price',
        'status',
    ];
    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'status' => 'boolean',
    ];
    public $translatable = ['name', 'description'];


    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function getImgAttribute(): string
    {
        return $this->image
            ? asset(Storage::url($this->image))
            : asset('images/default_subscription.png');
    }
    public function payments()
    {
        return $this->morphMany(Payment::class, 'serviceable');
    }
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
