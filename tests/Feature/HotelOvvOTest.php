<?php

use App\Models\User;
use App\Models\Role;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('non-authenticated users are redirected from dashboard to login', function () {
    $this->get('/dashboard')
        ->assertRedirect('/login');
});

test('front office staff is redirected to fo dashboard', function () {
    $this->artisan('db:seed');

    $user = User::where('email', 'fo@ovvo.com')->first();

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertRedirect('/fo/dashboard');
});

test('front office dashboard loads successfully for authorized staff', function () {
    $this->artisan('db:seed');

    $user = User::where('email', 'fo@ovvo.com')->first();

    $this->actingAs($user)
        ->get('/fo/dashboard')
        ->assertOk()
        ->assertSee('Room Status Grid')
        ->assertSee('Active Bookings');
});

test('fb dashboard is protected from unauthorized staff', function () {
    $this->artisan('db:seed');

    $user = User::where('email', 'fo@ovvo.com')->first();

    $this->actingAs($user)
        ->get('/fb/dashboard')
        ->assertStatus(403);
});

test('room checkout updates status and creates inspection', function () {
    $this->artisan('db:seed');

    $user = User::where('email', 'fo@ovvo.com')->first();
    $booking = \App\Models\Booking::where('status', 'checked_in')->first();

    $this->actingAs($user)
        ->post(route('fo.bookings.checkout', $booking->id))
        ->assertRedirect();

    $booking->refresh();
    expect($booking->status)->toBe('checked_out');
    expect($booking->room->status)->toBe('dirty');
    
    $inspection = \App\Models\HousekeepingInspection::where('booking_id', $booking->id)->first();
    expect($inspection)->not->toBeNull();
    expect($inspection->status)->toBe('pending');
});
