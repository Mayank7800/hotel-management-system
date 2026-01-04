<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Rooms
    Route::resource('rooms', RoomController::class);
    Route::post('/rooms/{room}/update-status', [RoomController::class, 'updateStatus'])->name('rooms.update-status');
    Route::get('/rooms/availability', [RoomController::class, 'availability'])->name('rooms.availability');
    Route::get('/rooms/maintenance', [RoomController::class, 'maintenance'])->name('rooms.maintenance');

    // Bookings
    Route::resource('bookings', BookingController::class);
    Route::post('/bookings/{booking}/check-in', [BookingController::class, 'checkIn'])->name('bookings.check-in');
    Route::post('/bookings/{booking}/check-out', [BookingController::class, 'checkOut'])->name('bookings.check-out');

    // Guests
    Route::resource('guests', GuestController::class);
    Route::get('/guests/search', [GuestController::class, 'search'])->name('guests.search');

    // Services
    Route::resource('services', ServiceController::class);
    Route::post('/services/{service}/toggle-availability', [ServiceController::class, 'toggleAvailability'])->name('services.toggle-availability');
    Route::get('/services/report/usage', [ServiceController::class, 'usageReport'])->name('services.report');

    // Room Types
    Route::resource('room-types', RoomTypeController::class);
    Route::post('/room-types/{roomType}/toggle-status', [RoomTypeController::class, 'toggleStatus'])->name('room-types.toggle-status');

});



