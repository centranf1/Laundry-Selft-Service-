<?php

use App\Models\User;

test('public registration is disabled', function () {
    $this->get('/register')->assertNotFound();
    $this->postJson('/register', [])->assertNotFound();
});

test('users created without an explicit role default to staff', function () {
    $user = User::factory()->create();

    expect($user->refresh()->role)->toBe('staff');
});
