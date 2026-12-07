<?php

namespace App\Contracts;

interface SmartDeviceController
{
    public function testConnection(): array;

    public function turnOn(string $deviceId): array;

    public function turnOff(string $deviceId): array;
}
