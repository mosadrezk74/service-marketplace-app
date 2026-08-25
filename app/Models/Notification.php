<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'body',
        'type',
        'is_read',
    ];

    protected $casts = [
        'title' => 'array',
        'body' => 'array',
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getLocalizedTitleAttribute(): string
    {
        $lang = optional(auth()->user())->lang
            ?: (app()->getLocale() ?: 'ar');

        $title = $this->title;

        if (is_string($title)) {
            $decoded = json_decode($title, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $title = $decoded;
            }
        }

        if (is_array($title)) {
             return (string) ($title[$lang]
                ?? $title['ar']
                ?? (count($title) ? reset($title) : ''));
        }

        return (string) ($title ?? '');
    }

    public function getLocalizedBodyAttribute(): string
    {
        $lang = optional(auth()->user())->lang
            ?: (app()->getLocale() ?: 'ar');

        $body = $this->body;

        if (is_string($body)) {
            $decoded = json_decode($body, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $body = $decoded;
            }
        }

        if (is_array($body)) {
             return (string) ($body[$lang]
                ?? $body['ar']
                ?? (count($body) ? reset($body) : ''));
        }

         return (string) ($body ?? '');
    }
}
