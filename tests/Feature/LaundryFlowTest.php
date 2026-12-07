<?php

use App\Jobs\ActivatePaidTransaction;
use App\Jobs\ProcessPaymentWebhook;
use App\Jobs\SendDeviceCommand;
use App\Models\Machine;
use App\Models\MachineCategory;
use App\Models\PaymentEvent;
use App\Models\PaymentGateway;
use App\Models\PricingRule;
use App\Models\Setting;
use App\Models\SmartConnection;
use App\Models\SmartDevice;
use App\Models\Transaction;
use App\Models\UsageSession;
use App\Services\Device\TuyaCloudController;
use App\Services\Session\PaymentSettlementService;
use App\Services\Session\SessionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

afterEach(function () {
    Carbon::setTestNow();
});

test('customer scans, pays, activates, extends, and expires a machine session', function () {
    Carbon::setTestNow('2026-12-07 10:00:00');
    config([
        'services.midtrans.urls.sandbox' => 'https://api.sandbox.midtrans.com',
        'services.midtrans.transaction_expiry_minutes' => 15,
    ]);

    $gateway = PaymentGateway::create([
        'name' => 'Midtrans',
        'provider' => 'midtrans',
        'environment' => 'sandbox',
        'server_key' => 'test-server-key',
        'client_key' => 'test-client-key',
        'is_active' => true,
    ]);
    $category = MachineCategory::create(['name' => 'Cuci', 'slug' => 'flow-cuci', 'is_active' => true]);
    $machine = Machine::create([
        'category_id' => $category->id,
        'name' => 'Mesin Flow',
        'code' => 'FLOW-01',
        'status' => 'available',
        'is_active' => true,
    ]);
    $connection = SmartConnection::create([
        'name' => 'Tuya Flow',
        'base_url' => 'https://tuya.example.test',
        'client_id' => 'test-client',
        'client_secret' => 'test-secret',
        'is_active' => true,
    ]);
    $device = SmartDevice::create([
        'smart_connection_id' => $connection->id,
        'machine_id' => $machine->id,
        'device_id' => 'plug-flow',
        'connectivity_status' => 'online',
        'power_status' => 'off',
    ]);
    Setting::create(['key' => 'pricing_minimum_amount', 'value' => '5000']);
    Setting::create(['key' => 'pricing_maximum_amount', 'value' => '10000']);
    Setting::create(['key' => 'pricing_rounding_increment', 'value' => '1000']);
    PricingRule::create([
        'minimum_amount' => 5000,
        'maximum_amount' => 10000,
        'duration_minutes' => 30,
        'priority' => 100,
        'is_active' => true,
    ]);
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
    Http::fake([
        'https://api.sandbox.midtrans.com/v2/charge' => Http::sequence()
            ->push([
                'qr_string' => 'qris-initial',
                'actions' => [['name' => 'generate-qr-code', 'url' => 'https://example.test/initial.png']],
            ], 201)
            ->push([
                'qr_string' => 'qris-extension',
                'actions' => [['name' => 'generate-qr-code', 'url' => 'https://example.test/extension.png']],
            ], 201),
    ]);

    $this->get(route('customer.machine.show', $machine->qr_token))
        ->assertOk()
        ->assertSee('Mesin Flow');

    $createPayment = function (string $purpose) use ($machine): Transaction {
        $this->post(route('customer.payment.store', ['token' => $machine->qr_token]), [
            'amount' => 5000,
            'purpose' => $purpose,
        ])->assertRedirect();

        return Transaction::latest('id')->firstOrFail();
    };
    $settlePayment = function (Transaction $transaction): void {
        $payload = [
            'order_id' => $transaction->external_id,
            'status_code' => '200',
            'gross_amount' => '5000.00',
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
        ];
        $payload['signature_key'] = hash('sha512', $transaction->external_id.'2005000.00test-server-key');

        $this->postJson(route('webhooks.midtrans'), $payload)->assertOk();
        $event = PaymentEvent::where('transaction_id', $transaction->id)->firstOrFail();
        (new ProcessPaymentWebhook($event->id))->handle(app(PaymentSettlementService::class));
        (new ActivatePaidTransaction($transaction->id))->handle(app(SessionService::class));
    };

    $initial = $createPayment('initial');
    $this->get(route('customer.payment.show', [
        'token' => $machine->qr_token,
        'transaction' => $initial,
    ]))->assertOk()->assertSee('initial.png');
    $settlePayment($initial);

    $session = UsageSession::where('machine_id', $machine->id)->firstOrFail();
    $onCommand = $session->deviceCommands()->where('action', 'on')->firstOrFail();
    (new SendDeviceCommand($onCommand->id))->handle();
    expect($session->fresh()->status)->toBe('active')
        ->and($machine->fresh()->status)->toBe('in_use')
        ->and($device->fresh()->power_status)->toBe('on');

    $extension = $createPayment('extension');
    $settlePayment($extension);
    expect($session->fresh()->duration_minutes)->toBe(60)
        ->and($session->fresh()->ends_at->toDateTimeString())->toBe('2026-12-07 11:00:00')
        ->and($extension->fresh()->usage_session_id)->toBe($session->id);

    Carbon::setTestNow('2026-12-07 11:00:00');
    expect(app(SessionService::class)->expireDueSessions())->toBe(1);
    $offCommand = $session->deviceCommands()->where('action', 'off')->firstOrFail();
    (new SendDeviceCommand($offCommand->id))->handle();

    expect($session->fresh()->status)->toBe('expired')
        ->and($machine->fresh()->status)->toBe('available')
        ->and($device->fresh()->power_status)->toBe('off');
});
