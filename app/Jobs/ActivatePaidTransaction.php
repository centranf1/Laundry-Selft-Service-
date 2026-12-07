<?php

namespace App\Jobs;

use App\Models\Transaction;
use App\Services\Session\SessionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ActivatePaidTransaction implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly int $transactionId) {}

    public function handle(SessionService $sessions): void
    {
        $transaction = Transaction::find($this->transactionId);
        if ($transaction) {
            $sessions->applyPaidTransaction($transaction);
        }
    }
}
