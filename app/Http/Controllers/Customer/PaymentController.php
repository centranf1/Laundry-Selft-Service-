<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\PaymentGateway;
use App\Models\Transaction;
use App\Services\Payment\MidtransPaymentGateway;
use App\Services\Payment\PaymentAmount;
use App\Services\Payment\PaymentService;
use App\Services\Session\PaymentSettlementService;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use RuntimeException;

class PaymentController extends Controller
{
    public function store(Request $request, string $token, PaymentService $payments)
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
            'purpose' => ['sometimes', 'string', 'in:initial,extension'],
        ]);

        $machine = Machine::where('qr_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        try {
            $transaction = $payments->create(
                $machine,
                (int) $validated['amount'],
                $validated['purpose'] ?? 'initial'
            );
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['amount' => $exception->getMessage()]);
        }

        return to_route('customer.payment.show', [
            'token' => $token,
            'transaction' => $transaction,
        ]);
    }

    public function show(string $token, Transaction $transaction)
    {
        abort_unless($transaction->machine->qr_token === $token, 404);
        $qrImageDataUri = null;
        if ($transaction->qr_string) {
            $writer = new Writer(new ImageRenderer(new RendererStyle(480), new SvgImageBackEnd));
            $qrImageDataUri = 'data:image/svg+xml;base64,'.base64_encode($writer->writeString($transaction->qr_string));
        }

        return view('customer.payment', [
            'transaction' => $transaction,
            'token' => $token,
            'qrImageDataUri' => $qrImageDataUri,
        ]);
    }

    public function status(string $token, Transaction $transaction, PaymentSettlementService $settlements): JsonResponse
    {
        abort_unless($transaction->machine->qr_token === $token, 404);

        $gateway = PaymentGateway::where('provider', 'midtrans')->where('is_active', true)->first();
        if (! $gateway) {
            return response()->json(['status' => $transaction->status], 503);
        }

        $adapter = new MidtransPaymentGateway($gateway);
        try {
            $status = $adapter->getStatus($transaction->external_id);
        } catch (RuntimeException $exception) {
            report($exception);

            return response()->json([
                'status' => $transaction->status,
                'error' => 'Status pembayaran belum dapat diperiksa.',
            ], 503);
        }

        if ($adapter->verifyNotification($status)
            && PaymentAmount::matches($transaction->amount, $status['gross_amount'] ?? null)
            && strtolower($status['transaction_status']) === 'settlement'
            && ($status['fraud_status'] ?? 'accept') === 'accept') {
            $settlements->markPaid($transaction);
        } elseif ($transaction->status === 'pending'
            && in_array(strtolower($status['transaction_status'] ?? ''), ['expire', 'cancel', 'deny'], true)) {
            $transaction->update([
                'status' => strtolower($status['transaction_status']) === 'deny'
                    ? 'failed'
                    : 'expired',
            ]);
        }

        return response()->json(['status' => $transaction->fresh()->status]);
    }
}
