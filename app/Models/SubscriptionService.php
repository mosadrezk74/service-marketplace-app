<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

class SubscriptionService extends Model
{
    use HasTranslations;

    protected $fillable = [
        'package_id',
        'name',
        'description',
        'image',
        'period_type',
        'sub_title',
        'features_ar',
        'features_en',
        'status',

    ];
    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'period_type' => 'array',
        'sub_title' => 'array',
        'features_ar' => 'array',
        'features_en' => 'array',
        'status' => 'boolean',
    ];

    public $translatable = [
        'name',
        'description',
        'sub_title'
    ];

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

    public function getFeaturesAttribute(): string
    {
        $lang = request()->header('Accept-Language', app()->getLocale());
        $key = in_array($lang, ['ar', 'en']) ? $lang : app()->getLocale();
        $features = $this->{'features_' . $key} ?? [];

        if (is_array($features)) {
            return collect($features)
                ->map(fn($f) => $f['title'] ?? '')
                ->filter()
                ->implode(" \n ");
        }

        return '';
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

}
