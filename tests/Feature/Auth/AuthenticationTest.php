<?php

use App\Models\CashShift;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

function createCashier(array $attributes = []): User
{
    return User::query()->create(array_merge([
        'name' => 'Kasir Test',
        'email' => 'kasir@example.com',
        'pin' => Hash::make('1234'),
        'role' => 'user',
        'is_active' => true,
    ], $attributes));
}

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertSuccessful()
        ->assertHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
});

test('authenticated users are redirected from login to kasir', function () {
    $user = createCashier();

    $response = $this->actingAs($user)->get('/login');

    $response->assertRedirect(route('kasir.index', absolute: false));
});

test('users can authenticate using pin and continue an open cash shift', function () {
    $user = createCashier();
    $shift = CashShift::query()->create([
        'user_id' => $user->id,
        'opening_balance' => 100000,
        'expected_balance' => 100000,
        'status' => 'open',
    ]);

    $response = $this->post('/login', [
        'user_id' => $user->id,
        'pin' => '1234',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('kasir.index', absolute: false));

    $this->get(route('kasir.index'))
        ->assertSuccessful()
        ->assertViewHas('openShift', fn (?CashShift $openShift): bool => $openShift?->is($shift) === true);
});

test('users can not authenticate with invalid pin', function () {
    $user = createCashier();

    $this->post('/login', [
        'user_id' => $user->id,
        'pin' => '9999',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = createCashier();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
