<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGateway;
use App\Models\PaymentGateway as PaymentGatewayModel;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransPaymentGateway implements PaymentGateway
{
    public function __construct(private readonly PaymentGatewayModel $gateway) {}

    public function createCharge(array $payload): array
    {
        $response = Http::acceptJson()
            ->withHeaders([
                'Authorization' => 'Basic '.base64_encode($this->gateway->server_key.':'),
                'Content-Type' => 'application/json',
            ])
            ->post($this->chargeUrl(), [
                'payment_type' => 'qris',
                'transaction_details' => [
                    'order_id' => $payload['external_id'],
                    'gross_amount' => $payload['amount'],
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Midtrans gagal membuat transaksi QRIS.');
        }

        return $response->json();
    }

    public function getStatus(string $externalId): array
    {
        $base = $this->gateway->environment === 'production'
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        $response = Http::acceptJson()
            ->withHeaders([
                'Authorization' => 'Basic '.base64_encode($this->gateway->server_key.':'),
                'Content-Type' => 'application/json',
            ])
            ->get($base.'/v2/'.rawurlencode($externalId).'/status');

        if (! $response->successful()) {
            throw new RuntimeException('Midtrans gagal mengambil status transaksi.');
        }

        return $response->json();
    }

    public function verifyNotification(array $payload): bool
    {
        $required = ['order_id', 'status_code', 'gross_amount', 'signature_key'];
        foreach ($required as $key) {
            if (! isset($payload[$key])) {
                return false;
            }
        }

        $signature = hash('sha512',
            $payload['order_id'].$payload['status_code'].(string) $payload['gross_amount'].($this->gateway->server_key ?? '')
        );

        return hash_equals($signature, (string) $payload['signature_key']);
    }

    private function chargeUrl(): string
    {
        $base = $this->gateway->environment === 'production'
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        return $base.'/v2/charge';
    }
}
