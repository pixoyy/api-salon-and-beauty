<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DiscountController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\StylistController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::post('auth/refresh', [AuthController::class, 'refresh']);

    Route::get('stylists', [StylistController::class, 'index']);
    Route::get('stylists/search', [StylistController::class, 'search']);
    Route::get('stylists/{id}', [StylistController::class, 'show']);

    Route::get('services', [ServiceController::class, 'index']);
    Route::get('services/search', [ServiceController::class, 'search']);
    Route::get('services/{id}', [ServiceController::class, 'show']);

    Route::get('user/profile', [UserController::class, 'profile']);
    Route::put('user/profile', [UserController::class, 'updateProfile']);
    Route::post('user/change-password', [UserController::class, 'changePassword']);

    Route::get('discounts/active', [DiscountController::class, 'active']);
    Route::post('discounts/validate', [DiscountController::class, 'validate']);

    Route::prefix('bookings')->group(function () {
        Route::get('/', [BookingController::class, 'index']);
        Route::get('available-slots', [BookingController::class, 'availableSlots']);
        Route::get('check-availability', [BookingController::class, 'checkAvailability']);
        Route::post('/', [BookingController::class, 'store']);
        Route::get('{id}', [BookingController::class, 'show']);
        Route::put('{id}', [BookingController::class, 'update']);
        Route::patch('{id}/cancel', [BookingController::class, 'cancel']);
    });

    Route::get('dashboard', [DashboardController::class, 'index']);

    Route::get('stylists/{stylist}/reviews', [ReviewController::class, 'index']);
    Route::post('reviews', [ReviewController::class, 'store']);
});
