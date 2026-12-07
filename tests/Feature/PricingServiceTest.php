<?php

use App\Models\Machine;
use App\Models\MachineCategory;
use App\Models\PricingRule;
use App\Models\Setting;
use App\Services\Pricing\PricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;

uses(RefreshDatabase::class);

function createPricingMachine(): array
{
    $category = MachineCategory::create(['name' => 'Cuci', 'slug' => 'cuci', 'is_active' => true]);
    $machine = Machine::create([
        'category_id' => $category->id,
        'name' => 'Mesin 01',
        'code' => 'MCH-01',
        'status' => 'available',
        'is_active' => true,
    ]);

    Setting::create(['key' => 'pricing_minimum_amount', 'value' => '5000']);
    Setting::create(['key' => 'pricing_maximum_amount', 'value' => '100000']);
    Setting::create(['key' => 'pricing_rounding_increment', 'value' => '1000']);

    return [$machine, $category];
}

test('default rule calculates duration', function () {
    [$machine] = createPricingMachine();
    PricingRule::create([
        'minimum_amount' => 5000,
        'maximum_amount' => 10000,
        'duration_minutes' => 30,
        'priority' => 100,
        'is_active' => true,
    ]);

    $result = app(PricingService::class)->calculate($machine, 5500);

    expect($result['amount'])->toBe(6000)
        ->and($result['duration_minutes'])->toBe(30);
});

test('machine rule has priority over category and default rules', function () {
    [$machine, $category] = createPricingMachine();
    PricingRule::create([
        'minimum_amount' => 5000,
        'maximum_amount' => 10000,
        'duration_minutes' => 30,
        'priority' => 100,
        'is_active' => true,
    ]);
    PricingRule::create([
        'category_id' => $category->id,
        'minimum_amount' => 5000,
        'maximum_amount' => 10000,
        'duration_minutes' => 45,
        'priority' => 100,
        'is_active' => true,
    ]);
    PricingRule::create([
        'machine_id' => $machine->id,
        'minimum_amount' => 5000,
        'maximum_amount' => 10000,
        'duration_minutes' => 60,
        'priority' => 100,
        'is_active' => true,
    ]);

    $result = app(PricingService::class)->calculate($machine, 5000);

    expect($result['duration_minutes'])->toBe(60);
});

test('scope priority takes precedence over arbitrarily high rule priority', function () {
    [$machine] = createPricingMachine();
    PricingRule::create([
        'minimum_amount' => 5000,
        'maximum_amount' => 10000,
        'duration_minutes' => 30,
        'priority' => 500001,
        'is_active' => true,
    ]);
    PricingRule::create([
        'machine_id' => $machine->id,
        'minimum_amount' => 5000,
        'maximum_amount' => 10000,
        'duration_minutes' => 60,
        'priority' => 1,
        'is_active' => true,
    ]);

    $result = app(PricingService::class)->calculate($machine, 5000);

    expect($result['duration_minutes'])->toBe(60);
});

test('category rule applies when no machine rule exists', function () {
    [$machine, $category] = createPricingMachine();
    PricingRule::create([
        'category_id' => $category->id,
        'minimum_amount' => 5000,
        'maximum_amount' => 10000,
        'duration_minutes' => 45,
        'priority' => 100,
        'is_active' => true,
    ]);

    $result = app(PricingService::class)->calculate($machine, 8000);

    expect($result['duration_minutes'])->toBe(45);
});

test('nominal outside configured bounds is rejected', function () {
    [$machine] = createPricingMachine();

    expect(fn () => app(PricingService::class)->calculate($machine, 4000))
        ->toThrow(InvalidArgumentException::class);
});
