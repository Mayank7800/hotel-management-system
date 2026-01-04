<?php

use App\Http\Controllers\Api\RoomApiController;
use App\Http\Controllers\Api\BookingApiController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'message' => 'RoomIQ API is running',
        'timestamp' => now()->toDateTimeString(),
    ]);
});

// Public API routes
Route::post('/login', [AuthController::class, 'apiLogin']);
Route::post('/register', [AuthController::class, 'apiRegister']);

// Protected API routes
Route::middleware(['api.auth'])->group(function () {
    Route::get('/rooms', [RoomApiController::class, 'index']);
    Route::get('/rooms/available', [RoomApiController::class, 'available']);
    Route::get('/bookings', [BookingApiController::class, 'index']);
    Route::post('/bookings', [BookingApiController::class, 'store']);
    
    // Admin only API routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin/stats', function () {
            return response()->json([
                'total_rooms' => \App\Models\Room::count(),
                'total_bookings' => \App\Models\Booking::count(),
                'total_guests' => \App\Models\Guest::count(),
            ]);
        });
    });
});