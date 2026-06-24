<?php

use App\Models\Booking;
use App\Models\HousekeepingInspection;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('non-authenticated users are redirected from dashboard to login', function () {
    $this->get('/dashboard')
        ->assertRedirect('/login');
});

test('front office staff is redirected to fo dashboard', function () {
    $this->artisan('db:seed');

    $user = User::where('email', 'fo@ayla.com')->first();

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertRedirect('/fo/dashboard');
});

test('front office dashboard loads successfully for authorized staff', function () {
    $this->artisan('db:seed');

    $user = User::where('email', 'fo@ayla.com')->first();

    $this->actingAs($user)
        ->get('/fo/dashboard')
        ->assertOk()
        ->assertSee('Room Status Grid')
        ->assertSee('Active Bookings');
});

test('fb dashboard is protected from unauthorized staff', function () {
    $this->artisan('db:seed');

    $user = User::where('email', 'fo@ayla.com')->first();

    $this->actingAs($user)
        ->get('/fb/dashboard')
        ->assertStatus(403);
});

test('room checkout updates status and creates inspection', function () {
    $this->artisan('db:seed');

    $foUser = User::where('email', 'fo@ayla.com')->first();
    $hkUser = User::where('email', 'hk@ayla.com')->first();
    $booking = Booking::where('status', 'checked_in')->first();

    // 1. FO initiates checkout -> status changes to checkout_pending, pending inspection created
    $this->actingAs($foUser)
        ->post(route('fo.bookings.checkout', $booking->id))
        ->assertRedirect();

    $booking->refresh();
    expect($booking->status)->toBe('checkout_pending');

    $inspection = HousekeepingInspection::where('booking_id', $booking->id)->first();
    expect($inspection)->not->toBeNull();
    expect($inspection->status)->toBe('pending');

    // 2. Try to finalize checkout before inspection is complete -> should fail
    $this->actingAs($foUser)
        ->post(route('fo.bookings.checkout', $booking->id))
        ->assertRedirect()
        ->assertSessionHas('error');

    // 3. HK completes the inspection
    $this->actingAs($hkUser)
        ->post(route('hk.inspections.complete', $inspection->id), [
            'condition_notes' => 'Room clean, no issues.',
            'damage_charge' => 0,
        ])
        ->assertRedirect();

    $inspection->refresh();
    expect($inspection->status)->toBe('completed');

    // 4. FO finalizes checkout -> status becomes checked_out, room becomes dirty
    $this->actingAs($foUser)
        ->post(route('fo.bookings.checkout', $booking->id))
        ->assertRedirect()
        ->assertSessionHas('success');

    $booking->refresh();
    expect($booking->status)->toBe('checked_out');
    expect($booking->room->status)->toBe('dirty');
});
