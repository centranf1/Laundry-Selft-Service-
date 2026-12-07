<?php

namespace App\Jobs;

use App\Models\DeviceCommand;
use App\Models\Machine;
use App\Models\SmartDevice;
use App\Services\Device\TuyaCloudController;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Throwable;

class SendDeviceCommand implements ShouldQueue
{
    use Queueable;

    public int $tries;

    public array $backoff;

    public function __construct(private readonly int $commandId)
    {
        $this->tries = config('devices.command_max_attempts');
        $this->backoff = config('devices.command_backoff_seconds');
    }

    public function handle(): void
    {
        $command = DB::transaction(function () {
            $locked = DeviceCommand::query()->lockForUpdate()->find($this->commandId);
            if (! $locked || in_array($locked->status, ['success', 'failed'], true)) {
                return null;
            }

            $locked->increment('attempts');
            $locked->update(['status' => 'running']);

            return $locked->fresh()->load('smartDevice.connection');
        });

        if (! $command) {
            return;
        }

        $device = $command->smartDevice;
        try {
            $controller = app()->bound(TuyaCloudController::class)
                ? app(TuyaCloudController::class)
                : new TuyaCloudController($device->connection);
            $response = $command->action === 'on'
                ? $controller->turnOn($device->device_id)
                : $controller->turnOff($device->device_id);

            DB::transaction(function () use ($command, $device, $response) {
                $locked = DeviceCommand::query()->lockForUpdate()->findOrFail($command->id);
                if ($locked->status === 'success') {
                    return;
                }

                $locked->update([
                    'status' => 'success',
                    'response_payload' => $response,
                    'error_message' => null,
                    'completed_at' => now(),
                ]);
                SmartDevice::whereKey($device->id)->update([
                    'connectivity_status' => 'online',
                    'power_status' => $command->action === 'on' ? 'on' : 'off',
                    'last_seen_at' => now(),
                ]);

                $session = $locked->usageSession()->lockForUpdate()->first();
                if (! $session) {
                    return;
                }

                if ($command->action === 'on' && $session->status === 'pending_activation') {
                    $startedAt = now();
                    $session->update([
                        'status' => 'active',
                        'started_at' => $startedAt,
                        'ends_at' => $startedAt->copy()->addMinutes($session->duration_minutes),
                        'version' => $session->version + 1,
                        'failure_reason' => null,
                    ]);
                    Machine::whereKey($session->machine_id)->update(['status' => 'in_use']);
                } elseif ($command->action === 'off' && $session->status === 'ending') {
                    $session->update([
                        'status' => 'expired',
                        'ended_at' => now(),
                        'version' => $session->version + 1,
                        'failure_reason' => null,
                    ]);
                    Machine::whereKey($session->machine_id)
                        ->whereDoesntHave('smartDevice', fn ($query) => $query->where('power_status', 'on'))
                        ->update(['status' => 'available']);
                }
            });
        } catch (Throwable $exception) {
            $isFinalAttempt = $command->attempts >= $this->tries;
            DB::transaction(function () use ($command, $device, $exception, $isFinalAttempt) {
                $locked = DeviceCommand::query()->lockForUpdate()->find($command->id);
                if (! $locked || $locked->status === 'success') {
                    return;
                }

                $locked->update([
                    'status' => $isFinalAttempt ? 'failed' : 'retrying',
                    'error_message' => $exception->getMessage(),
                ]);
                SmartDevice::whereKey($device->id)->update(['connectivity_status' => 'offline']);

                $session = $isFinalAttempt
                    ? $locked->usageSession()->lockForUpdate()->first()
                    : null;
                if ($session) {
                    $session->update([
                        'status' => $command->action === 'on' ? 'activation_failed' : 'device_error',
                        'ended_at' => now(),
                        'failure_reason' => $exception->getMessage(),
                        'version' => $session->version + 1,
                    ]);
                    Machine::whereKey($session->machine_id)->update(['status' => 'offline']);
                }
            });

            if (! $isFinalAttempt) {
                throw $exception;
            }
        }
    }
}
