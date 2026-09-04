<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('a user can register', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'phone' => '+15551234567',
    ]);

    $response->assertCreated()
        ->assertJsonPath('user.email', 'jane@example.com');

    $user = User::where('email', 'jane@example.com')->firstOrFail();

    expect(Hash::check('password123', $user->password))->toBeTrue();
});

test('registration requires matching passwords', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'password123',
        'password_confirmation' => 'different123',
        'phone' => '+15551234567',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('password');
});
