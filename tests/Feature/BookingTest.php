<?php

use App\Models\Service;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('autenticated user can create a booking for a service', function(){
    $user = User::factory()->create();
    $service = Service::factory()->create();
    
    $response = $this->actingAs($user)->post('/bookings', [
        'service_id' => $service->id,
        'date' => '2026-01-15',
        'time' => '10:00',
    ]);
    
    $response->assertStatus(302);
    
    $this->assertDatabaseHas('bookings', [
        'user_id' => $user->id,
        'service_id' => $service->id,
        'date' => '2026-01-15',
        'time' => '10:00',
    ]);
});

test('booking requires service_id, date and time', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/bookings', [
        'service_id' => '',
        'date' => '',
        'time' => '',
    ]);

    $response->assertSessionHasErrors(['service_id', 'date', 'time']);
});

test('booking date cannot be in the past', function () {
    $user = User::factory()->create();
    $service = Service::factory()->create();

    $response = $this->actingAs($user)->post('/bookings', [
        'service_id' => $service->id,
        'date' => now()->subDay()->toDateString(), // tegnapi dátum
        'time' => '10:00',
    ]);

    $response->assertSessionHasErrors(['date']);
});

test('cannot book the same service at the same time twice', function(){
    $user = User::factory()->create();
    $service = Service::factory()->create();
    
    Booking::create([
        'user_id' => $user->id,
        'service_id' => $service->id,
        'date' => '2026-01-15',
        'time' => '10:00',
    ]);
    
    $response = $this->actingAs($user)->post('/bookings', [
        'service_id' => $service->id,
        'date' => '2026-01-15',
        'time' => '10:00',
    ]);
    
    $response->assertSessionHasErrors(['time']);
    $this->assertEquals(1, Booking::count());
});