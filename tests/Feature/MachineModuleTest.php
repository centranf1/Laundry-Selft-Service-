<?php

use App\Models\Machine;
use App\Models\MachineCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can create category and machine with permanent QR token', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->post(route('admin.machine-categories.store'), [
        'name' => 'Mesin Cuci',
        'slug' => 'mesin-cuci',
        'is_active' => 1,
    ])->assertRedirect(route('admin.machine-categories.index'));

    $category = MachineCategory::where('slug', 'mesin-cuci')->firstOrFail();

    $this->actingAs($admin)->post(route('admin.machines.store'), [
        'category_id' => $category->id,
        'name' => 'Mesin 01',
        'code' => 'MCH-01',
        'status' => 'available',
        'is_active' => 1,
    ])->assertRedirect(route('admin.machines.index'));

    $machine = Machine::where('code', 'MCH-01')->firstOrFail();
    expect(strlen($machine->qr_token))->toBeGreaterThanOrEqual(32);
});

test('QR route opens matching customer machine page', function () {
    $category = MachineCategory::create(['name' => 'Cuci', 'slug' => 'cuci', 'is_active' => true]);
    $machine = Machine::create([
        'category_id' => $category->id,
        'name' => 'Mesin 02',
        'code' => 'MCH-02',
        'status' => 'available',
        'is_active' => true,
    ]);

    $this->get(route('customer.machine.show', ['token' => $machine->qr_token]))
        ->assertOk()
        ->assertSee('Mesin 02');
});

test('machine QR SVG can be downloaded by admin', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $category = MachineCategory::create(['name' => 'Cuci', 'slug' => 'cuci', 'is_active' => true]);
    $machine = Machine::create([
        'category_id' => $category->id,
        'name' => 'Mesin 03',
        'code' => 'MCH-03',
        'status' => 'available',
        'is_active' => true,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.machines.qr', $machine))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml');
});
