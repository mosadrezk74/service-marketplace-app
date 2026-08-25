<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ShortLink extends Model
{
    protected $fillable = ['code', 'original_url'];

    public static function createShortLink($url)
    {
        $code = Str::random(8);
        return self::create([
            'code' => $code,
            'original_url' => $url,
        ]);
    }

    public function getShortUrl(): string
    {
        return url('/s/' . $this->code);
    }
}
