<?php

namespace App\Jobs;

use App\Models\PaymentEvent;
use App\Models\Transaction;
use App\Services\Payment\PaymentAmount;
use App\Services\Session\PaymentSettlementService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class ProcessPaymentWebhook implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly int $eventId) {}

    public function handle(PaymentSettlementService $settlements): void
    {
        DB::transaction(function () use ($settlements) {
            $event = PaymentEvent::lockForUpdate()->find($this->eventId);
            if (! $event || $event->processed_at) {
                return;
            }

            $payload = $event->payload;
            $transaction = $event->transaction_id
                ? Transaction::lockForUpdate()->find($event->transaction_id)
                : null;

            if (! $transaction) {
                $event->update(['processed_at' => now()]);

                return;
            }

            if (! PaymentAmount::matches($transaction->amount, $payload['gross_amount'])) {
                $event->update(['processed_at' => now()]);

                return;
            }

            $status = strtolower((string) $payload['transaction_status']);
            if ($status === 'settlement' && ($payload['fraud_status'] ?? 'accept') === 'accept') {
                if ($transaction->status !== 'paid') {
                    $settlements->markPaid($transaction);
                }
            } elseif ($transaction->status === 'pending' && in_array($status, ['expire', 'cancel', 'deny'], true)) {
                $transaction->update(['status' => $status === 'deny' ? 'failed' : 'expired']);
            }

            $event->update([
                'status' => $status,
                'processed_at' => now(),
            ]);
        });
    }
}
