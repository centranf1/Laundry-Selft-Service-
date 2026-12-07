<?php

namespace App\Contracts;

interface PaymentGateway
{
    public function createCharge(array $payload): array;

    public function getStatus(string $externalId): array;

    public function verifyNotification(array $payload): bool;
}
