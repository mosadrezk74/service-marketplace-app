<?php

namespace App\Repositories;

use App\Models\UserDevice;

class UserDeviceRepository
{
    public function updateOrCreateByDeviceId(string $deviceId, array $data): UserDevice
    {
        return UserDevice::updateOrCreate(
            ['device_id' => $deviceId],
            $data
        );
    }
}
