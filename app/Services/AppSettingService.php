<?php

namespace App\Services;

use App\Models\User;

class AppSettingService
{
    public function toggleIsNotify(User $user): void
    {
        $newValue = !$user->is_notify;
        $user->update(['is_notify' => $newValue]);
    }
}
