<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MpesaController;   

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResource('movies', MovieController::class);
Route::apiResource('users', \App\Http\Controllers\UserController::class);

// ──────────────────────────────
// M-PESA ROUTES
// ──────────────────────────────

// 1. Trigger payment → this sends STK push to phone
Route::post('/pay', [MpesaController::class, 'pay']);

// 2. M-Pesa will call this when user enters PIN (success or fail)
Route::post('/mpesa/stk/callback', [MpesaController::class, 'callback']);

// 
Route::post('/mpesa/timeout', [MpesaController::class, 'timeout']);


Route::post('mpesa/callback', [BookingController::class, 'mpesaCallback']);

// 5. Test endpoint (very )
Route::post('mpesa/test', function (Request $request) {
    \Illuminate\Support\Facades\Log::info('M-Pesa Test Callback:', $request->all());
    return response()->json(['status' => 'test callback received']);
});