<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/booking/checkout', [BookingController::class, 'checkout'])->name('booking.checkout');
Route::post('/booking/checkout', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/confirmation/{enrollment}', [BookingController::class, 'confirmation'])->name('booking.confirmation');
Route::post('/booking/schedules/{schedule}/reschedule', [BookingController::class, 'reschedule'])->name('booking.reschedule');

// Endpoint webhook / callback dari Midtrans
Route::post('/api/midtrans/callback', [MidtransWebhookController::class, 'handle'])->name('midtrans.callback');

Route::middleware(['auth'])->group(function () {
    Route::get('/akun', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/akun/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
});