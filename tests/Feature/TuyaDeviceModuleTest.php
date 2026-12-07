<?php

use App\Models\DeviceCommand;
use App\Models\Machine;
use App\Models\MachineCategory;
use App\Models\SmartConnection;
use App\Models\SmartDevice;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

test('one machine can be mapped to one Smart Plug and command is queued', function () {
    Queue::fake();
    $admin = User::factory()->create(['role' => 'admin']);
    $connection = SmartConnection::create([
        'name' => 'Koneksi Utama',
        'base_url' => 'https://example.test',
        'client_id' => 'client-id',
        'client_secret' => 'client-secret',
        'is_active' => true,
    ]);
    $category = MachineCategory::create(['name' => 'Cuci', 'slug' => 'cuci', 'is_active' => true]);
    $machine = Machine::create([
        'category_id' => $category->id,
        'name' => 'Mesin 01',
        'code' => 'MCH-01',
        'status' => 'available',
        'is_active' => true,
    ]);

    $device = SmartDevice::create([
        'smart_connection_id' => $connection->id,
        'machine_id' => $machine->id,
        'device_id' => 'tuya-device-01',
        'model' => 'plug-model',
        'connectivity_status' => 'offline',
        'power_status' => 'off',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.smart-devices.command', $device), ['action' => 'on'])
        ->assertRedirect();

    expect(DeviceCommand::where('smart_device_id', $device->id)->where('action', 'on')->exists())->toBeTrue();
});

test('Smart Plug credentials are encrypted at rest', function () {
    $connection = SmartConnection::create([
        'name' => 'Koneksi Utama',
        'base_url' => 'https://example.test',
        'client_id' => 'visible-only-in-object',
        'client_secret' => 'secret-visible-only-in-object',
        'is_active' => true,
    ]);

    expect($connection->client_id)->toBe('visible-only-in-object');

    $raw = DB::table('smart_connections')->where('id', $connection->id)->first();
    expect($raw->client_id)->not->toBe('visible-only-in-object')
        ->and($raw->client_secret)->not->toBe('secret-visible-only-in-object');
});

test('second Smart Plug cannot be mapped to same machine', function () {
    $connection = SmartConnection::create([
        'name' => 'Koneksi Utama',
        'base_url' => 'https://example.test',
        'client_id' => 'client-id',
        'client_secret' => 'client-secret',
        'is_active' => true,
    ]);
    $category = MachineCategory::create(['name' => 'Cuci', 'slug' => 'cuci', 'is_active' => true]);
    $machine = Machine::create([
        'category_id' => $category->id,
        'name' => 'Mesin 01',
        'code' => 'MCH-01',
        'status' => 'available',
        'is_active' => true,
    ]);
    SmartDevice::create([
        'smart_connection_id' => $connection->id,
        'machine_id' => $machine->id,
        'device_id' => 'tuya-device-01',
    ]);

    expect(fn () => SmartDevice::create([
        'smart_connection_id' => $connection->id,
        'machine_id' => $machine->id,
        'device_id' => 'tuya-device-02',
    ]))->toThrow(QueryException::class);
});
