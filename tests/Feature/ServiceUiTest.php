<?php

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated user can view create service form', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('services.create'));

    $response->assertStatus(200);
    $response->assertSee('Create service');
    $response->assertSee('Name');
    $response->assertSee('Duration');
    $response->assertSee('Price');
    $response->assertSee('Save');
});

test('authenticated user can create service and see it in list', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/services', [
            'name' => 'Laravel oktatás',
            'description' => 'Backend képzés',
            'duration' => 90,
            'price' => 15000,
        ])->assertRedirect('/services');

    $this->assertDatabaseHas('services', [
        'name' => 'Laravel oktatás',
    ]);

    $response = $this->actingAs($user)->get('/services');
    $response->assertSee('Laravel oktatás');
});

test('authenticated user can edit a service', function () {
    $user = User::factory()->create();
    $service = Service::factory()->create([
        'name' => 'Eredeti név',
        'description' => 'Eredeti leírás',
        'duration' => 60,
        'price' => 10000,
    ]);

    $this->actingAs($user)
        ->put(route('services.update', $service), [
            'name' => 'Frissített név',
            'description' => 'Frissített leírás',
            'duration' => 90,
            'price' => 15000,
        ])
        ->assertRedirect(route('services.index'));

    $this->assertDatabaseHas('services', [
        'id' => $service->id,
        'name' => 'Frissített név',
    ]);
});

test('authenticated user can delete a service', function () {
    $user = User::factory()->create();
    $service = Service::factory()->create([
        'name' => 'Törlendő service',
    ]);

    $this->actingAs($user)
        ->delete(route('services.destroy', $service))
        ->assertRedirect(route('services.index'));

    $this->assertDatabaseMissing('services', [
        'id' => $service->id,
    ]);
});

test('create form shows validation errors', function () {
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
