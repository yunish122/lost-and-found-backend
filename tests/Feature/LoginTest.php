<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('a user can log in with valid credentials and stay authenticated', function () {
    $user = User::create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => Hash::make('password123'),
        'phone' => '+15551234567',
    ]);

    $response = $this->postJson('/api/login', [
        'mail' => 'jane@example.com',
        'pass' => 'password123',
    ]);

    $response->assertOk()
        ->assertJsonPath('user.email', 'jane@example.com')
        ->assertJsonPath('message', 'Login successful.');

    $this->assertAuthenticated();

    $me = $this->getJson('/api/me');

    $me->assertOk()
        ->assertJsonPath('user.id', $user->id)
        ->assertJsonPath('user.email', 'jane@example.com');
});

test('login fails with the wrong password', function () {
    User::create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => Hash::make('password123'),
        'phone' => '+15551234567',
    ]);

    $response = $this->postJson('/api/login', [
        'mail' => 'jane@example.com',
        'pass' => 'wrong-password',
    ]);

    $response->assertStatus(401)
        ->assertJsonPath('message', 'Invalid credentials.');

    $this->assertGuest();
});

test('login fails for an unknown user', function () {
    $response = $this->postJson('/api/login', [
        'mail' => 'missing@example.com',
        'pass' => 'password123',
    ]);

    $response->assertStatus(401)
        ->assertJsonPath('message', 'Invalid credentials.');

    $this->assertGuest();
});

test('login validation fails when mail is missing', function () {
    $response = $this->postJson('/api/login', [
        'pass' => 'password123',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('mail');
});

test('login validation fails when pass is missing', function () {
    $response = $this->postJson('/api/login', [
        'mail' => 'jane@example.com',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('pass');
});

test('login validation fails for an invalid mail format', function () {
    $response = $this->postJson('/api/login', [
        'mail' => 'not-an-email',
        'pass' => 'password123',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('mail');
});
