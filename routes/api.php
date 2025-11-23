<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderApiController;

// Login (generate token)
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    // Get logged-in user
    Route::get('/me', [AuthController::class, 'me']);

    // Create order
    Route::post('/orders', [OrderApiController::class, 'store']);
});
