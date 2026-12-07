<?php

namespace App\Services\Payment;

use App\Models\Machine;
use App\Models\PaymentGateway;
use App\Models\Transaction;
use App\Services\Pricing\PricingService;
use Illuminate\Support\Str;
use InvalidArgumentException;

class PaymentService
{
    public function __construct(private readonly PricingService $pricing) {}

    public function create(Machine $machine, int $amount, string $purpose = 'initial'): Transaction
    {
        if (! in_array($purpose, ['initial', 'extension'], true)) {
            throw new InvalidArgumentException('Tujuan transaksi tidak valid.');
        }

        $calculation = $this->pricing->calculate($machine, $amount);
        $gateway = PaymentGateway::where('provider', 'midtrans')->where('is_active', true)->first();

        if (! $gateway) {
            throw new InvalidArgumentException('Gateway pembayaran aktif belum dikonfigurasi.');
        }

        $externalId = 'laundry-'.$purpose.'-'.Str::ulid();
        $transaction = Transaction::create([
            'machine_id' => $machine->id,
            'pricing_rule_id' => $calculation['rule_id'],
            'external_id' => $externalId,
            'provider' => 'midtrans',
            'amount' => $calculation['amount'],
            'duration_minutes' => $calculation['duration_minutes'],
            'purpose' => $purpose,
            'status' => 'pending',
        ]);

        $adapter = new MidtransPaymentGateway($gateway);
        $charge = $adapter->createCharge([
            'external_id' => $externalId,
            'amount' => $calculation['amount'],
        ]);

        $actions = collect($charge['actions'] ?? []);
        $qrUrl = $actions->firstWhere('name', 'generate-qr-code')['url'] ?? null;

        $transaction->update([
            'qr_string' => $charge['qr_string'] ?? null,
            'qr_url' => $qrUrl,
            'expires_at' => now()->addMinutes(config('services.midtrans.transaction_expiry_minutes')),
        ]);

        return $transaction->fresh();
    }
}
