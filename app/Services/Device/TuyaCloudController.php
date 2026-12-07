<?php

namespace App\Services\Device;

use App\Contracts\SmartDeviceController;
use App\Models\SmartConnection;
use RuntimeException;

class TuyaCloudController implements SmartDeviceController
{
    public function __construct(private readonly SmartConnection $connection) {}

    public function testConnection(): array
    {
        if (! $this->connection->client_id || ! $this->connection->client_secret) {
            throw new RuntimeException('Kredensial Tuya belum dikonfigurasi.');
        }

        throw new RuntimeException('Integrasi Tuya sedang diblokir menunggu kredensial sandbox dan endpoint resmi yang aktif.');
    }

    public function turnOn(string $deviceId): array
    {
        throw new RuntimeException('Perintah ON belum dapat dijalankan: integrasi Tuya diblokir.');
    }

    public function turnOff(string $deviceId): array
    {
        throw new RuntimeException('Perintah OFF belum dapat dijalankan: integrasi Tuya diblokir.');
    }
}
