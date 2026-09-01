<?php

test('example', function () {
    $data = [
        'name' => 'Yunish',
        'mail' => 'yunish123@test.com',
        'pass' => 'password123',
        'confirmPassword' => 'password123',
        'phNum'=>'9879871093'
    ];

    $response = $this->postJson('/api/register', $data);

    $response->assertStatus(201);

    $this->assertDatabaseHas('users', [
    'name' => 'Yunish',
    'mail' => 'yunish123@test.com',    
    ]);
});
