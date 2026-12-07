<?php

use App\Jobs\SendDeviceCommand;
use App\Models\Machine;
use App\Models\Transaction;
use App\Services\Device\TuyaCloudController;
use App\Services\Session\SessionService;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

$root = dirname(__DIR__, 2);
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

[$script, $transactionId, $machineId, $barrier, $worker, $holdsMachine] = $argv;
$waitFor = static function (string $path): bool {
    $deadline = microtime(true) + 15;
    while (! is_file($path) && microtime(true) < $deadline) {
        usleep(1000);
    }

    return is_file($path);
};

file_put_contents($barrier.'/ready-'.$worker, 'ready');
if (! $waitFor($barrier.'/start')) {
    exit(2);
}

app()->instance(TuyaCloudController::class, new class extends TuyaCloudController
{
    public function __construct() {}

    public function turnOn(string $deviceId): array
    {
        return ['success' => true];
    }

    public function turnOff(string $deviceId): array
    {
        return ['success' => true];
    }
});

try {
    $applyPaidTransaction = static function () use ($transactionId): void {
        app(SessionService::class)->applyPaidTransaction(Transaction::findOrFail((int) $transactionId));
    };

    if ($holdsMachine === '1') {
        DB::transaction(function () use ($machineId, $barrier, $waitFor, $applyPaidTransaction): void {
            Machine::query()->lockForUpdate()->findOrFail((int) $machineId);
            file_put_contents($barrier.'/locked', 'locked');
            if (! $waitFor($barrier.'/release')) {
                throw new RuntimeException('Timed out waiting for the test coordinator.');
            }
            $applyPaidTransaction();
        });
    } else {
        file_put_contents($barrier.'/contending', 'contending');
        $applyPaidTransaction();
    }
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class.': '.$exception->getMessage());

    exit(1);
}
