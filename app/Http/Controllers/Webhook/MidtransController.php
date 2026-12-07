<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessPaymentWebhook;
use App\Models\PaymentEvent;
use App\Models\PaymentGateway;
use App\Models\Transaction;
use App\Services\Payment\MidtransPaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MidtransController extends Controller
{
    public function store(Request $request)
    {
        $payload = $request->validate([
            'order_id' => ['required', 'string'],
            'status_code' => ['required', 'string'],
            'gross_amount' => ['required'],
            'signature_key' => ['required', 'string'],
            'transaction_status' => ['required', 'string'],
        ] + [
            'transaction_id' => ['nullable', 'string'],
            'fraud_status' => ['nullable', 'string'],
        ]);

        $gateway = PaymentGateway::where('provider', 'midtrans')->where('is_active', true)->first();
        if (! $gateway) {
            abort(503, 'Gateway tidak aktif.');
        }

        $adapter = new MidtransPaymentGateway($gateway);
        if (! $adapter->verifyNotification($payload)) {
            abort(403, 'Signature tidak valid.');
        }

        $transaction = Transaction::where('external_id', $payload['order_id'])->first();
        $eventId = hash('sha256', implode(':', [
            $payload['order_id'],
            strtolower($payload['transaction_status']),
            $payload['status_code'],
            $payload['gross_amount'],
        ]));

        DB::transaction(function () use ($payload, $transaction, $eventId) {
            $created = PaymentEvent::query()->insertOrIgnore([
                'event_id' => $eventId,
                'transaction_id' => $transaction?->id,
                'provider' => 'midtrans',
                'status' => strtolower($payload['transaction_status']),
                'payload' => json_encode($payload, JSON_THROW_ON_ERROR),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (! $created) {
                return;
            }

            $event = PaymentEvent::where('event_id', $eventId)->lockForUpdate()->firstOrFail();
            ProcessPaymentWebhook::dispatch($event->id)->afterCommit();
        });

        return response()->json(['status' => 'ok']);
    }
}
