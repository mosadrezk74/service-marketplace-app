<?php

namespace App\Services;

use App\Constants\ArqamConstant;
use App\Mail\SendOtpCode;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    public function generateCode(): string
    {
        return (string) rand(100000, 999999);
    }

    public function cacheCode(string $keyPrefix, string $identifier, string $otp, int $minutes = null): void
    {
        $ttl = $minutes ?? ArqamConstant::OtpCacheTime;
        Cache::put($keyPrefix . $identifier, $otp, now()->addMinutes($ttl));
    }

    public function sendCodeByEmail(string $email, string $otp): void
    {
        Mail::to($email)->send(new SendOtpCode($otp));
    }

    public function validateCode(string $keyPrefix, string $identifier, string $otp): bool
    {
        $cached = (string) Cache::get($keyPrefix . $identifier);
        return $cached && $cached === $otp;
    }

    public function forgetCode(string $keyPrefix, string $identifier): void
    {
        Cache::forget($keyPrefix . $identifier);
    }
}
