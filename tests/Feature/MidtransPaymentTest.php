<?php

use App\Models\Machine;
use App\Models\MachineCategory;
use App\Models\PaymentEvent;
use App\Models\PaymentGateway;
use App\Models\PricingRule;
use App\Models\Setting;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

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
    $this->postJson(route('webhooks.midtrans'), $payload)->assertOk();

    expect(PaymentEvent::count())->toBe(1);
    expect($transaction->fresh()->status)->toBe('paid');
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

    expect($transaction->fresh()->status)->toBe('pending');
});
