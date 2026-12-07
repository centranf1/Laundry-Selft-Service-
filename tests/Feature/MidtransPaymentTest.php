<?php

use App\Jobs\ProcessPaymentWebhook;
use App\Models\Machine;
use App\Models\MachineCategory;
use App\Models\PaymentEvent;
use App\Models\PaymentGateway;
use App\Models\PricingRule;
use App\Models\Setting;
use App\Models\Transaction;
use App\Services\Session\PaymentSettlementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

uses(RefreshDatabase::class);

function createMidtransGateway(): PaymentGateway
{
    return PaymentGateway::create([
        'name' => 'Midtrans',
        'provider' => 'midtrans',
        'environment' => 'sandbox',
        'server_key' => 'test-server-key',
        'client_key' => 'test-client-key',
        'is_active' => true,
    ]);
}

function createPaymentMachine(): Machine
{
    $category = MachineCategory::create(['name' => 'Cuci', 'slug' => 'cuci', 'is_active' => true]);

    return Machine::create([
        'category_id' => $category->id,
        'name' => 'Mesin 01',
        'code' => 'MCH-01',
        'status' => 'available',
        'is_active' => true,
    ]);
}

function processPaymentEvent(PaymentEvent $event): void
{
    (new ProcessPaymentWebhook($event->id))->handle(app(PaymentSettlementService::class));
}

test('customer can create a pending QRIS transaction', function () {
    createMidtransGateway();
    $machine = createPaymentMachine();
    Setting::create(['key' => 'pricing_minimum_amount', 'value' => '5000']);
    Setting::create(['key' => 'pricing_maximum_amount', 'value' => '100000']);
    Setting::create(['key' => 'pricing_rounding_increment', 'value' => '1000']);
    PricingRule::create([
        'minimum_amount' => 5000,
        'maximum_amount' => 100000,
        'duration_minutes' => 30,
        'priority' => 100,
        'is_active' => true,
    ]);

    Http::fake([
        'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
            'status_code' => '201',
            'transaction_status' => 'pending',
            'order_id' => 'pending-order',
            'gross_amount' => '5000.00',
            'qr_string' => '000201010212',
            'actions' => [
                ['name' => 'generate-qr-code', 'url' => 'https://example.test/qr.png'],
            ],
        ], 201),
    ]);

    $this->post(route('customer.payment.store', ['token' => $machine->qr_token]), [
        'amount' => 5000,
        'purpose' => 'initial',
    ])
        ->assertRedirect();

    expect(Transaction::where('machine_id', $machine->id)->where('status', 'pending')->exists())->toBeTrue();
});

test('signed Midtrans webhook marks transaction paid once and duplicate is deduplicated', function () {
    createMidtransGateway();
    $machine = createPaymentMachine();
    $transaction = Transaction::create([
        'machine_id' => $machine->id,
        'external_id' => 'laundry-test-001',
        'provider' => 'midtrans',
        'amount' => 5000,
        'duration_minutes' => 30,
        'purpose' => 'initial',
        'status' => 'pending',
    ]);

    $payload = [
        'order_id' => $transaction->external_id,
        'status_code' => '200',
        'gross_amount' => '5000.00',
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
        'signature_key' => hash('sha512', 'laundry-test-0012005000.00test-server-key'),
    ];

    $this->postJson(route('webhooks.midtrans'), $payload)->assertOk();
    $event = PaymentEvent::firstOrFail();
    processPaymentEvent($event);
    $this->postJson(route('webhooks.midtrans'), $payload)->assertOk();
    processPaymentEvent($event->fresh());

    expect(PaymentEvent::count())->toBe(1);
    expect($transaction->fresh()->status)->toBe('paid')
        ->and($event->fresh()->processed_at)->not->toBeNull();
});

test('invalid signature is rejected', function () {
    createMidtransGateway();
    $machine = createPaymentMachine();
    Transaction::create([
        'machine_id' => $machine->id,
        'external_id' => 'laundry-test-002',
        'provider' => 'midtrans',
        'amount' => 5000,
        'duration_minutes' => 30,
        'purpose' => 'initial',
        'status' => 'pending',
    ]);

    $this->postJson(route('webhooks.midtrans'), [
        'order_id' => 'laundry-test-002',
        'status_code' => '200',
        'gross_amount' => '5000.00',
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
        'signature_key' => 'invalid',
    ])->assertForbidden();
});

test('expired notification changes transaction to expired', function () {
    createMidtransGateway();
    $machine = createPaymentMachine();
    $transaction = Transaction::create([
        'machine_id' => $machine->id,
        'external_id' => 'laundry-test-expired',
        'provider' => 'midtrans',
        'amount' => 5000,
        'duration_minutes' => 30,
        'purpose' => 'initial',
        'status' => 'pending',
    ]);

    $payload = [
        'order_id' => $transaction->external_id,
        'status_code' => '202',
        'gross_amount' => '5000.00',
        'transaction_status' => 'expire',
        'fraud_status' => 'accept',
    ];
    $payload['signature_key'] = hash('sha512', 'laundry-test-expired2025000.00test-server-key');

    $this->postJson(route('webhooks.midtrans'), $payload)->assertOk();
    processPaymentEvent(PaymentEvent::firstOrFail());

    expect($transaction->fresh()->status)->toBe('expired');
});

test('notification with mismatched gross amount does not mark transaction paid', function () {
    createMidtransGateway();
    $machine = createPaymentMachine();
    $transaction = Transaction::create([
        'machine_id' => $machine->id,
        'external_id' => 'laundry-test-mismatch',
        'provider' => 'midtrans',
        'amount' => 5000,
        'duration_minutes' => 30,
        'purpose' => 'initial',
        'status' => 'pending',
    ]);

    $payload = [
        'order_id' => $transaction->external_id,
        'status_code' => '200',
        'gross_amount' => '5000.01',
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
    ];
    $payload['signature_key'] = hash('sha512', 'laundry-test-mismatch2005000.01test-server-key');

    $this->postJson(route('webhooks.midtrans'), $payload)->assertOk();
    processPaymentEvent(PaymentEvent::firstOrFail());

    expect($transaction->fresh()->status)->toBe('pending');
});

test('a late expiry event cannot reverse a paid transaction', function () {
    createMidtransGateway();
    $machine = createPaymentMachine();
    $transaction = Transaction::create([
        'machine_id' => $machine->id,
        'external_id' => 'laundry-test-late-expiry',
        'provider' => 'midtrans',
        'amount' => 5000,
        'duration_minutes' => 30,
        'purpose' => 'initial',
        'status' => 'pending',
    ]);

    $paidPayload = [
        'order_id' => $transaction->external_id,
        'status_code' => '200',
        'gross_amount' => '5000.00',
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
    ];
    $paidPayload['signature_key'] = hash('sha512', 'laundry-test-late-expiry2005000.00test-server-key');
    $this->postJson(route('webhooks.midtrans'), $paidPayload)->assertOk();
    processPaymentEvent(PaymentEvent::latest('id')->firstOrFail());

    $expiredPayload = [
        'order_id' => $transaction->external_id,
        'status_code' => '202',
        'gross_amount' => '5000.00',
        'transaction_status' => 'expire',
        'fraud_status' => 'accept',
    ];
    $expiredPayload['signature_key'] = hash('sha512', 'laundry-test-late-expiry2025000.00test-server-key');
    $this->postJson(route('webhooks.midtrans'), $expiredPayload)->assertOk();
    processPaymentEvent(PaymentEvent::latest('id')->firstOrFail());

    expect($transaction->fresh()->status)->toBe('paid');
});

test('payment status endpoint surfaces gateway failures for retry', function () {
    createMidtransGateway();
    $machine = createPaymentMachine();
    $transaction = Transaction::create([
        'machine_id' => $machine->id,
        'external_id' => 'laundry-test-status-error',
        'provider' => 'midtrans',
        'amount' => 5000,
        'duration_minutes' => 30,
        'purpose' => 'initial',
        'status' => 'pending',
    ]);

    Http::fake([
        'https://api.sandbox.midtrans.com/v2/laundry-test-status-error/status' => Http::response([], 503),
    ]);

    $this->getJson(route('customer.payment.status', [
        'token' => $machine->qr_token,
        'transaction' => $transaction,
    ]))
        ->assertStatus(503)
        ->assertJson([
            'status' => 'pending',
            'error' => 'Status pembayaran belum dapat diperiksa.',
        ]);
});

test('payment status polling cannot expire a transaction that is already paid', function () {
    createMidtransGateway();
    $machine = createPaymentMachine();
    $transaction = Transaction::create([
        'machine_id' => $machine->id,
        'external_id' => 'laundry-test-paid-status',
        'provider' => 'midtrans',
        'amount' => 5000,
        'duration_minutes' => 30,
        'purpose' => 'initial',
        'status' => 'paid',
        'paid_at' => now(),
    ]);
    $status = [
        'order_id' => $transaction->external_id,
        'status_code' => '202',
        'gross_amount' => '5000.00',
        'transaction_status' => 'expire',
        'signature_key' => hash('sha512', 'laundry-test-paid-status2025000.00test-server-key'),
    ];

    Http::fake([
        'https://api.sandbox.midtrans.com/v2/laundry-test-paid-status/status' => Http::response($status),
    ]);

    $this->getJson(route('customer.payment.status', [
        'token' => $machine->qr_token,
        'transaction' => $transaction,
    ]))->assertOk()->assertJson(['status' => 'paid']);

    expect($transaction->fresh()->status)->toBe('paid');
});

test('payment creation endpoint applies a per-client rate limit', function () {
    $machine = createPaymentMachine();

    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->postJson(route('customer.payment.store', ['token' => $machine->qr_token]), [])
            ->assertUnprocessable();
    }

    $this->postJson(route('customer.payment.store', ['token' => $machine->qr_token]), [])
        ->assertTooManyRequests();
});

test('simultaneous duplicate webhooks are stored and settled only once', function () {
    createMidtransGateway();
    $machine = createPaymentMachine();
    $transaction = Transaction::create([
        'machine_id' => $machine->id,
        'external_id' => 'laundry-test-concurrent-webhook',
        'provider' => 'midtrans',
        'amount' => 5000,
        'duration_minutes' => 30,
        'purpose' => 'initial',
        'status' => 'pending',
    ]);
    $payload = [
        'order_id' => $transaction->external_id,
        'status_code' => '200',
        'gross_amount' => '5000.00',
        'transaction_status' => 'settlement',
        'fraud_status' => 'accept',
    ];
    $payload['signature_key'] = hash('sha512', 'laundry-test-concurrent-webhook2005000.00test-server-key');
    $barrier = sys_get_temp_dir().'/laundry-webhook-concurrency-'.Str::uuid();
    File::makeDirectory($barrier);
    file_put_contents($barrier.'/payload', json_encode($payload, JSON_THROW_ON_ERROR));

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
    $workerPath = base_path('tests/Support/concurrent_webhook_worker.php');
    $processes = [
        new Process([PHP_BINARY, $workerPath, $barrier, 'first'], base_path(), $environment),
        new Process([PHP_BINARY, $workerPath, $barrier, 'second'], base_path(), $environment),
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

        foreach ($processes as $process) {
            $process->wait();
            expect($process->isSuccessful())->toBeTrue($process->getErrorOutput());
        }

        expect(PaymentEvent::where('transaction_id', $transaction->id)->count())->toBe(1)
            ->and(PaymentEvent::where('transaction_id', $transaction->id)->firstOrFail()->processed_at)->not->toBeNull()
            ->and($transaction->fresh()->status)->toBe('paid');
    } finally {
        foreach ($processes as $process) {
            if ($process->isRunning()) {
                $process->stop(1);
            }
        }

        DB::table('usage_sessions')->where('machine_id', $machine->id)->delete();
        DB::table('payment_events')->where('transaction_id', $transaction->id)->delete();
        DB::table('transactions')->where('id', $transaction->id)->delete();
        DB::table('machines')->where('id', $machine->id)->delete();
        DB::table('machine_categories')->where('id', $machine->category_id)->delete();
        DB::table('payment_gateways')->where('provider', 'midtrans')->delete();
        File::deleteDirectory($barrier);
    }
});
