<?php

namespace App\Services\Session;

use App\Jobs\SendDeviceCommand;
use App\Models\Machine;
use App\Models\Transaction;
use App\Models\UsageSession;
use App\Services\Device\DeviceCommandService;
use Illuminate\Support\Facades\DB;

class SessionService
{
    public function __construct(private readonly DeviceCommandService $commands) {}

    public function applyPaidTransaction(Transaction $transaction): ?UsageSession
    {
        return DB::transaction(function () use ($transaction) {
            $lockedTransaction = Transaction::query()->lockForUpdate()->findOrFail($transaction->id);
            if ($lockedTransaction->status !== 'paid' || $lockedTransaction->usage_session_id) {
                return $lockedTransaction->usage_session_id
                    ? UsageSession::find($lockedTransaction->usage_session_id)
                    : null;
            }

            $machine = Machine::query()->lockForUpdate()->findOrFail($lockedTransaction->machine_id);
            $activeSession = UsageSession::query()
                ->where('machine_id', $machine->id)
                ->where('status', 'active')
                ->where('ends_at', '>', now())
                ->lockForUpdate()
                ->first();

            if ($activeSession) {
                $activeSession->update([
                    'ends_at' => $activeSession->ends_at->addMinutes($lockedTransaction->duration_minutes),
                    'duration_minutes' => $activeSession->duration_minutes + $lockedTransaction->duration_minutes,
                    'version' => $activeSession->version + 1,
                ]);
                $lockedTransaction->update(['usage_session_id' => $activeSession->id]);

                return $activeSession->fresh();
            }

            $pendingSession = UsageSession::query()
                ->where('machine_id', $machine->id)
                ->where('status', 'pending_activation')
                ->lockForUpdate()
                ->first();

            if ($pendingSession) {
                $pendingSession->increment('duration_minutes', $lockedTransaction->duration_minutes);
                $pendingSession->increment('version');
                $lockedTransaction->update(['usage_session_id' => $pendingSession->id]);

                return $pendingSession->fresh();
            }

            $session = UsageSession::create([
                'machine_id' => $machine->id,
                'initial_transaction_id' => $lockedTransaction->id,
                'duration_minutes' => $lockedTransaction->duration_minutes,
                'status' => 'pending_activation',
                'version' => 1,
            ]);
            $lockedTransaction->update(['usage_session_id' => $session->id]);

            $device = $machine->smartDevice;
            if (! $device) {
                $session->update([
                    'status' => 'activation_failed',
                    'failure_reason' => 'Mesin belum memiliki Smart Plug terdaftar.',
                    'ended_at' => now(),
                    'version' => $session->version + 1,
                ]);
                $machine->update(['status' => 'offline']);

                return $session->fresh();
            }

            $command = $this->commands->enqueue($device, 'on', $session->id);
            SendDeviceCommand::dispatch($command->id)->afterCommit();

            return $session->fresh();
        });
    }

    public function expireDueSessions(): int
    {
        $sessionIds = UsageSession::query()
            ->where('status', 'active')
            ->where('ends_at', '<=', now())
            ->orderBy('ends_at')
            ->pluck('id');

        $expiredCount = 0;
        foreach ($sessionIds as $sessionId) {
            $scheduled = DB::transaction(function () use ($sessionId) {
                $session = UsageSession::query()->lockForUpdate()->find($sessionId);
                if (! $session || $session->status !== 'active' || $session->ends_at->isFuture()) {
                    return false;
                }

                $session->update([
                    'status' => 'ending',
                    'version' => $session->version + 1,
                ]);

                $device = Machine::findOrFail($session->machine_id)->smartDevice;
                if (! $device) {
                    $session->update([
                        'status' => 'device_error',
                        'failure_reason' => 'Smart Plug tidak tersedia untuk perintah OFF.',
                        'version' => $session->version + 1,
                    ]);

                    return false;
                }

                $command = $this->commands->enqueue($device, 'off', $session->id);
                SendDeviceCommand::dispatch($command->id)->afterCommit();

                return true;
            });

            if ($scheduled) {
                $expiredCount++;
            }
        }

        return $expiredCount;
    }

    public function timer(UsageSession $session): array
    {
        $now = now();
        $remaining = $session->status === 'active' && $session->ends_at
            ? max(0, $now->diffInSeconds($session->ends_at, false))
            : 0;

        return [
            'status' => $session->status,
            'remaining_seconds' => $remaining,
            'ends_at' => $session->ends_at?->toIso8601String(),
            'version' => $session->version,
        ];
    }
}
