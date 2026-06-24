<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodBeverageController;
use App\Http\Controllers\FrontOfficeController;
use App\Http\Controllers\HousekeepingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    // Redirect dashboard root to role dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/notifications/{notification}/read', [DashboardController::class, 'markNotificationRead'])->name('notifications.read');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 1. Admin Module (Role 1)
    Route::middleware(['role:1'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::post('/rooms', [AdminController::class, 'storeRoom'])->name('rooms.store');
        Route::put('/rooms/{room}', [AdminController::class, 'updateRoom'])->name('rooms.update');
        Route::delete('/rooms/{room}', [AdminController::class, 'destroyRoom'])->name('rooms.destroy');
        Route::put('/room-types/{type}', [AdminController::class, 'updateRoomType'])->name('room_types.update');
    });

    // 2. Front Office Module (Role 2 or Admin 1)
    Route::middleware(['role:1,2'])->prefix('fo')->name('fo.')->group(function () {
        Route::get('/dashboard', [FrontOfficeController::class, 'index'])->name('dashboard');
        Route::post('/bookings', [FrontOfficeController::class, 'storeBooking'])->name('bookings.store');
        Route::post('/bookings/{booking}/check-in', [FrontOfficeController::class, 'checkIn'])->name('bookings.checkin');
        Route::post('/bookings/{booking}/check-out', [FrontOfficeController::class, 'checkOut'])->name('bookings.checkout');
        Route::post('/bookings/{booking}/laundry', [FrontOfficeController::class, 'storeLaundry'])->name('bookings.laundry');
        Route::post('/bookings/{booking}/food', [FrontOfficeController::class, 'storeFoodOrder'])->name('bookings.food');
        Route::get('/bookings/{booking}/invoice', [FrontOfficeController::class, 'invoice'])->name('bookings.invoice');
    });

    // 3. Housekeeping Module (Role 3 or Admin 1)
    Route::middleware(['role:1,3'])->prefix('hk')->name('hk.')->group(function () {
        Route::get('/dashboard', [HousekeepingController::class, 'index'])->name('dashboard');
        Route::post('/rooms/{room}/start-cleaning', [HousekeepingController::class, 'startCleaning'])->name('rooms.start_cleaning');
        Route::post('/rooms/{room}/finish-cleaning', [HousekeepingController::class, 'finishCleaning'])->name('rooms.finish_cleaning');
        Route::post('/rooms/{room}/maintenance', [HousekeepingController::class, 'startMaintenance'])->name('rooms.maintenance');
        Route::post('/rooms/{room}/update-status', [HousekeepingController::class, 'updateRoomStatus'])->name('rooms.update_status');
        Route::post('/inspections/{inspection}/complete', [HousekeepingController::class, 'completeInspection'])->name('inspections.complete');
        Route::post('/laundry/{laundry}/update', [HousekeepingController::class, 'updateLaundry'])->name('laundry.update');
    });

    // 4. Food & Beverage Module (Role 4 or Admin 1)
    Route::middleware(['role:1,4'])->prefix('fb')->name('fb.')->group(function () {
        Route::get('/dashboard', [FoodBeverageController::class, 'index'])->name('dashboard');
        Route::post('/menus', [FoodBeverageController::class, 'storeMenu'])->name('menus.store');
        Route::put('/menus/{menu}', [FoodBeverageController::class, 'updateMenu'])->name('menus.update');
        Route::delete('/menus/{menu}', [FoodBeverageController::class, 'destroyMenu'])->name('menus.destroy');
        Route::post('/orders/{order}/update', [FoodBeverageController::class, 'updateOrder'])->name('orders.update');
    });

    // 5. Reports (Role 1, 2, 3, 4 - All Roles)
    Route::middleware(['role:1,2,3,4'])->prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
    });
});

require __DIR__.'/auth.php';
