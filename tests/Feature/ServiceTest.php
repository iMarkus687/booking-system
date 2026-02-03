<?php

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('it can create a service with valid data', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/services', [
            'name' => 'Laravel oktatás',
            'description' => 'Backend képzés',
            'duration' => 90,
            'price' => 15000,
        ])
        ->assertRedirect('/services');

    $this->assertDatabaseHas('services', [
        'name' => 'Laravel oktatás',
    ]);
});

test('it validates required fields', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post('/services', [
            'name' => '',
            'duration' => 0,
            'price' => -100,
        ]);

    $response->assertSessionHasErrors(['name', 'duration', 'price']);
    $this->assertDatabaseCount('services', 0);
});
