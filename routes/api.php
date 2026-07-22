<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StylistController;
use App\Http\Controllers\Api\ServiceController;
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
});
