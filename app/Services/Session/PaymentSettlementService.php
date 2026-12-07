<?php

namespace App\Services\Session;

use App\Jobs\ActivatePaidTransaction;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class PaymentSettlementService
{
    public function markPaid(Transaction $transaction): Transaction
    {
        return DB::transaction(function () use ($transaction) {
            $locked = Transaction::query()->lockForUpdate()->findOrFail($transaction->id);
            if ($locked->status !== 'paid') {
                $locked->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
                ActivatePaidTransaction::dispatch($locked->id)->afterCommit();
            }

            return $locked->fresh();
        });
    }
}
