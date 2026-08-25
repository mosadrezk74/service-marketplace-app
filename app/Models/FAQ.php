<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class FAQ extends Model
{
    use HasTranslations;

    protected $table = 'f_a_q_s';

    protected $fillable = [
        'question',
        'answer',
        'status',
    ];

    public $translatable = [
        'question',
        'answer',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
