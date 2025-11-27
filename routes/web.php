<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;

Route::get('/', [MovieController::class, 'index'])->name('home');

Route::get('/contacts', function () {
    return view('contacts');
})->name('contacts');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/book/{movie}', [BookingController::class, 'create'])->name('book.create');
    Route::post('/book/{movie}', [BookingController::class, 'store'])->name('book.store');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', fn() => view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/admin/add-movie', fn() => view('admin.add-movie'))->name('admin.add-movie');
    Route::get('/admin/edit-movie/{movie}', function (\App\Models\Movie $movie) {
        return view('admin.edit-movie', compact('movie'));
    })->name('admin.edit-movie');
    Route::get('/admin/delete-movie/{movie}', function (\App\Models\Movie $movie) {
        return view('admin.delete-movie', compact('movie'));
    })->name('admin.delete-movie');
});

// M-PESA CALLBACK – PUBLIC & NO CSRF
Route::post('/mpesa/callback', [BookingController::class, 'mpesaCallback'])
    ->name('mpesa.callback')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

require __DIR__.'/auth.php';