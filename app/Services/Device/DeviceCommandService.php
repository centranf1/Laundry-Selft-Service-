<?php

namespace App\Services\Device;

use App\Models\DeviceCommand;
use App\Models\SmartDevice;

class DeviceCommandService
{
    public function enqueue(SmartDevice $smartDevice, string $action, ?int $usageSessionId = null): DeviceCommand
    {
        if (! in_array($action, ['on', 'off'], true)) {
            throw new \InvalidArgumentException('Aksi perangkat tidak valid.');
        }

        return DeviceCommand::create([
            'smart_device_id' => $smartDevice->id,
            'usage_session_id' => $usageSessionId,
            'action' => $action,
            'status' => 'pending',
            'attempts' => 0,
            'request_payload' => [
                'device_id' => $smartDevice->device_id,
                'action' => $action,
            ],
        ]);
    }
}
