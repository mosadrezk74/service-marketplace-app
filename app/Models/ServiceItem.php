<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

class ServiceItem extends Model
{
    use HasTranslations;

    protected $fillable = [
        'service_id',
        'name',
        'description_title',
        'description',
        'period_type',
        'price',
        'img',
        'status',
    ];

    public $translatable = ['name', 'description_title', 'description'];

    protected $casts = [
        'name' => 'array',
        'description_title' => 'array',
        'description' => 'array',
        'price' => 'decimal:2',
        'status' => 'boolean',
    ];

    public function getPeriodTypeAttribute($value)
    {
        if (empty($value)) {
            return [];
        }

        if ($this->isJson($value)) {
            return json_decode($value, true) ?? [];
        }

        return [$value];
    }

    public function setPeriodTypeAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['period_type'] = json_encode($value);
        } elseif (is_string($value)) {
            $this->attributes['period_type'] = json_encode([$value]);
        } else {
            $this->attributes['period_type'] = null;
        }
    }

    private function isJson($string)
    {
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function getImgUrlAttribute(): string
    {
        return $this->img
            ? asset(Storage::url($this->img))
            : asset('images/default_service_item.png');
    }



    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function shouldShowPrice(): bool
    {
        return $this->service->service_type->isSubscription();
    }

    public function shouldShowPeriodType(): bool
    {
        return $this->service->service_type->isSubscription();
    }

    public function getPeriodTypeLabelsAttribute(): string
    {
        if (empty($this->period_type)) {
            return '';
        }

        $labels = [];
        foreach ((array)$this->period_type as $period) {
            $labels[] = __("service.{$period}");
        }

        return implode('، ', $labels);
    }
}
