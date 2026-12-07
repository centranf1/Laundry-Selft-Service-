<?php

use App\Models\AuditLog;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can view and update settings with an audit record', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    Setting::create(['key' => 'business_name', 'value' => 'Laundry Lama']);

    $this->actingAs($admin)
        ->put(route('admin.settings.update'), [
            'settings' => [
                ['key' => 'business_name', 'value' => 'Laundry Baru'],
            ],
        ])
        ->assertRedirect(route('admin.settings.index'));

    expect(Setting::where('key', 'business_name')->value('value'))->toBe('Laundry Baru');
    expect(AuditLog::where('action', 'settings.updated')->where('user_id', $admin->id)->exists())->toBeTrue();
});

test('non-admin cannot access admin settings', function () {
    $user = User::factory()->create(['role' => 'staff']);

    $this->actingAs($user)
        ->get(route('admin.settings.index'))
        ->assertForbidden();
});
