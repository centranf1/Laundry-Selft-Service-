<?php

use App\Jobs\SendDeviceCommand;
use App\Models\Machine;
use App\Models\MachineCategory;
use App\Models\SmartConnection;
use App\Models\SmartDevice;
use App\Models\Transaction;
use App\Models\UsageSession;
use App\Services\Device\TuyaCloudController;
use App\Services\Session\SessionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

uses(RefreshDatabase::class);

beforeEach(function () {
    Queue::fake();
});

afterEach(function () {
    Carbon::setTestNow();
});

function createSessionMachine(bool $withPlug = true): Machine
{
    $category = MachineCategory::create(['name' => 'Cuci', 'slug' => 'cuci', 'is_active' => true]);
    $machine = Machine::create([
        'category_id' => $category->id,
        'name' => 'Mesin 01',
        'code' => 'MCH-01',
        'status' => 'available',
        'is_active' => true,
    ]);

    if ($withPlug) {
        $connection = SmartConnection::create([
            'name' => 'Koneksi',
            'base_url' => 'https://tuya.example.test',
            'client_id' => 'client',
            'client_secret' => 'secret',
            'is_active' => true,
        ]);
        SmartDevice::create([
            'smart_connection_id' => $connection->id,
            'machine_id' => $machine->id,
            'device_id' => 'tuya-01',
            'connectivity_status' => 'online',
            'power_status' => 'off',
        ]);
    }

    return $machine;
}

function createPaidTransaction(Machine $machine, string $purpose = 'initial', int $minutes = 30): Transaction
{
    return Transaction::create([
        'machine_id' => $machine->id,
        'external_id' => 'tx-'.uniqid(),
        'provider' => 'midtrans',
        'amount' => 5000,
        'duration_minutes' => $minutes,
        'purpose' => $purpose,
        'status' => 'paid',
        'paid_at' => now(),
    ]);
}

function bindSuccessfulTuyaController(): void
{
    app()->instance(TuyaCloudController::class, new class extends TuyaCloudController
    {
        public function __construct() {}

        public function testConnection(): array
        {
            return ['success' => true];
        }

        public function turnOn(string $deviceId): array
        {
            return ['success' => true, 'device_id' => $deviceId];
        }

        public function turnOff(string $deviceId): array
        {
            return ['success' => true, 'device_id' => $deviceId];
        }
    });
}

test('paid transaction queues activation and session starts after device ON succeeds', function () {
    Carbon::setTestNow('2026-12-07 10:00:00');
    bindSuccessfulTuyaController();
    $machine = createSessionMachine();
    $transaction = createPaidTransaction($machine);

    $session = app(SessionService::class)->applyPaidTransaction($transaction);

    expect($session->status)->toBe('pending_activation')
        ->and($session->ends_at)->toBeNull();

    $command = $session->deviceCommands()->firstOrFail();
    (new SendDeviceCommand($command->id))->handle();

    $session->refresh();
    expect($session->status)->toBe('active')
        ->and($session->started_at->toDateTimeString())->toBe('2026-12-07 10:00:00')
        ->and($session->ends_at->toDateTimeString())->toBe('2026-12-07 10:30:00')
        ->and($machine->fresh()->status)->toBe('in_use')
        ->and($machine->smartDevice->fresh()->power_status)->toBe('on');
});

test('paid extension updates active session using server time and version', function () {
    Carbon::setTestNow('2026-12-07 10:00:00');
    bindSuccessfulTuyaController();
    $machine = createSessionMachine();
    $initial = createPaidTransaction($machine);
    $sessions = app(SessionService::class);
    $session = $sessions->applyPaidTransaction($initial);
    (new SendDeviceCommand($session->deviceCommands()->firstOrFail()->id))->handle();

    $extension = createPaidTransaction($machine, 'extension', 15);
    $extended = $sessions->applyPaidTransaction($extension);
    $secondExtension = createPaidTransaction($machine, 'extension', 10);
    $extendedAgain = $sessions->applyPaidTransaction($secondExtension);
    $duplicateExtension = $sessions->applyPaidTransaction($secondExtension);

    expect($extended->id)->toBe($session->id)
        ->and($extendedAgain->ends_at->toDateTimeString())->toBe('2026-12-07 10:55:00')
        ->and($extendedAgain->duration_minutes)->toBe(55)
        ->and($extendedAgain->version)->toBe(4)
        ->and($duplicateExtension->ends_at->toDateTimeString())->toBe('2026-12-07 10:55:00')
        ->and($duplicateExtension->version)->toBe(4)
        ->and($extension->fresh()->usage_session_id)->toBe($session->id)
        ->and($secondExtension->fresh()->usage_session_id)->toBe($session->id);
});

test('concurrent paid transactions for one machine share and extend the same session', function () {
    Carbon::setTestNow(Carbon::now()->addHour());
    bindSuccessfulTuyaController();
    $machine = createSessionMachine();
    $initial = createPaidTransaction($machine, 'initial', 30);
    $session = app(SessionService::class)->applyPaidTransaction($initial);
    (new SendDeviceCommand($session->deviceCommands()->firstOrFail()->id))->handle();
    $firstExtension = createPaidTransaction($machine, 'extension', 15);
    $secondExtension = createPaidTransaction($machine, 'extension', 10);
    $connectionId = $machine->smartDevice->smart_connection_id;
    $barrier = sys_get_temp_dir().'/laundry-session-concurrency-'.Str::uuid();
    File::makeDirectory($barrier);

    DB::commit();

    $database = config('database.connections.'.config('database.default'));
    $environment = [
        'APP_ENV' => 'testing',
        'APP_KEY' => config('app.key'),
        'DB_CONNECTION' => config('database.default'),
        'DB_HOST' => $database['host'],
        'DB_PORT' => (string) $database['port'],
        'DB_DATABASE' => $database['database'],
        'DB_USERNAME' => $database['username'],
        'DB_PASSWORD' => $database['password'],
        'DB_URL' => '',
        'QUEUE_CONNECTION' => 'sync',
        'CACHE_STORE' => 'array',
        'SESSION_DRIVER' => 'array',
    ];
    $workerPath = base_path('tests/Support/concurrent_session_worker.php');
    $processes = [
        new Process([PHP_BINARY, $workerPath, (string) $firstExtension->id, (string) $machine->id, $barrier, 'first', '1'], base_path(), $environment),
        new Process([PHP_BINARY, $workerPath, (string) $secondExtension->id, (string) $machine->id, $barrier, 'second', '0'], base_path(), $environment),
    ];

    try {
        foreach ($processes as $process) {
            $process->start();
        }

        $deadline = microtime(true) + 15;
        while ((! is_file($barrier.'/ready-first') || ! is_file($barrier.'/ready-second')) && microtime(true) < $deadline) {
            usleep(10000);
        }
        expect(is_file($barrier.'/ready-first') && is_file($barrier.'/ready-second'))->toBeTrue();

        file_put_contents($barrier.'/start', 'start');
        $deadline = microtime(true) + 15;
        while ((! is_file($barrier.'/locked') || ! is_file($barrier.'/contending')) && microtime(true) < $deadline) {
            usleep(10000);
        }
        expect(is_file($barrier.'/locked') && is_file($barrier.'/contending'))->toBeTrue();
        usleep(100000);
        file_put_contents($barrier.'/release', 'release');

        foreach ($processes as $process) {
            $process->wait();
            expect($process->isSuccessful())->toBeTrue($process->getErrorOutput());
        }

        $session = UsageSession::where('machine_id', $machine->id)->firstOrFail();
        expect(UsageSession::where('machine_id', $machine->id)->count())->toBe(1)
            ->and($session->duration_minutes)->toBe(55)
            ->and($session->status)->toBe('active')
            ->and($firstExtension->fresh()->usage_session_id)->toBe($session->id)
            ->and($secondExtension->fresh()->usage_session_id)->toBe($session->id);
    } finally {
        foreach ($processes as $process) {
            if ($process->isRunning()) {
                $process->stop(1);
            }
        }

        DB::table('device_commands')->where('smart_device_id', $machine->smartDevice->id)->delete();
        DB::table('usage_sessions')->where('machine_id', $machine->id)->delete();
        DB::table('transactions')->whereIn('id', [$initial->id, $firstExtension->id, $secondExtension->id])->delete();
        DB::table('smart_devices')->where('machine_id', $machine->id)->delete();
        DB::table('smart_connections')->where('id', $connectionId)->delete();
        DB::table('machines')->where('id', $machine->id)->delete();
        DB::table('machine_categories')->where('id', $machine->category_id)->delete();
        File::deleteDirectory($barrier);
    }
});

test('expiry scheduler queues OFF and closes session only after device response', function () {
    Carbon::setTestNow('2026-12-07 10:00:00');
    bindSuccessfulTuyaController();
    $machine = createSessionMachine();
    $transaction = createPaidTransaction($machine);
    $session = app(SessionService::class)->applyPaidTransaction($transaction);
    (new SendDeviceCommand($session->deviceCommands()->firstOrFail()->id))->handle();

    Carbon::setTestNow('2026-12-07 10:30:00');
    expect(app(SessionService::class)->expireDueSessions())->toBe(1);
    $session->refresh();
    expect($session->status)->toBe('ending');

    $offCommand = $session->deviceCommands()->where('action', 'off')->firstOrFail();
    (new SendDeviceCommand($offCommand->id))->handle();

    expect($session->fresh()->status)->toBe('expired')
        ->and($machine->fresh()->status)->toBe('available')
        ->and($machine->smartDevice->fresh()->power_status)->toBe('off');
});

test('activation failure is explicit when machine has no Smart Plug', function () {
    $machine = createSessionMachine(false);
    $session = app(SessionService::class)->applyPaidTransaction(createPaidTransaction($machine));

    expect($session->status)->toBe('activation_failed')
        ->and($session->failure_reason)->toContain('belum memiliki Smart Plug')
        ->and($machine->fresh()->status)->toBe('offline');
});

test('failed Tuya request is recorded and made retryable without losing attempt count', function () {
    Queue::fake();
    $machine = createSessionMachine();
    $transaction = createPaidTransaction($machine);
    $session = app(SessionService::class)->applyPaidTransaction($transaction);
    $command = $session->deviceCommands()->firstOrFail();

    expect(fn () => (new SendDeviceCommand($command->id))->handle())
        ->toThrow(RuntimeException::class, 'integrasi Tuya diblokir');

    expect($command->fresh()->attempts)->toBe(1)
        ->and($command->fresh()->status)->toBe('retrying')
        ->and($machine->smartDevice->fresh()->connectivity_status)->toBe('offline')
        ->and($session->fresh()->status)->toBe('pending_activation');
});
