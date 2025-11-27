<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MpesaController;
use App\Http\Controllers\UserController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Movie Routes (Admin only)
Route::middleware('admin')->group(function () {
    Route::apiResource('movies', MovieController::class);
    Route::apiResource('users', UserController::class);
});

// Custom search endpoint (public for frontend search)
Route::get('/movies/search', [MovieController::class, 'search'])
    ->name('api.movies.search');

// M-PESA & Booking Routes
Route::post('/pay', [MpesaController::class, 'pay']); // STK Push
Route::post('/mpesa/stk/callback', [MpesaController::class, 'callback']);
Route::post('/mpesa/timeout', [MpesaController::class, 'timeout']);
Route::post('mpesa/callback', [BookingController::class, 'mpesaCallback']);

// Test route (remove in production)
Route::post('mpesa/test', function (Request $request) {
    \Illuminate\Support\Facades\Log::info('M-Pesa Test Callback:', $request->all());
    return response()->json(['status' => 'test callback received']);
});