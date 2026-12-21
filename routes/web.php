<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Customer;
use Illuminate\Support\Facades\Route;

Route::get('/', [Customer\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/cart', [Customer\CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{item}', [Customer\CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{item}', [Customer\CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/cart', [Customer\CartController::class, 'store'])->name('cart.store');

    Route::get('/packages/{package:slug}/sewa', [Customer\PackageBookingController::class, 'create'])->name('packages.checkout');
    Route::post('/packages/{package:slug}/sewa', [Customer\PackageBookingController::class, 'store'])->name('packages.checkout.store');

    Route::get('/checkout', [Customer\CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [Customer\CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/payment/{booking}', [Customer\PaymentController::class, 'show'])->name('payment.show');
    Route::post('/payment/{booking}', [Customer\PaymentController::class, 'store'])->name('payment.store');

    Route::get('/booking/success/{booking}', [Customer\BookingSuccessController::class, 'show'])->name('booking.success');

    Route::get('/history', [Customer\HistoryController::class, 'index'])->name('history.index');
    Route::get('/history/{booking}', [Customer\HistoryController::class, 'show'])->name('history.show');
    Route::post('/history/{booking}/cancel', [Customer\HistoryController::class, 'cancel'])->name('history.cancel');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [Admin\BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::patch('/bookings/{booking}/notes', [Admin\BookingController::class, 'updateNotes'])->name('bookings.notes');

    Route::get('/payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [Admin\PaymentController::class, 'show'])->name('payments.show');
    Route::patch('/payments/{payment}/verify', [Admin\PaymentController::class, 'verify'])->name('payments.verify');

    Route::get('/returns', [Admin\ReturnController::class, 'index'])->name('returns.index');
    Route::get('/returns/{booking}', [Admin\ReturnController::class, 'inspect'])->name('returns.inspect');
    Route::post('/returns/{booking}', [Admin\ReturnController::class, 'store'])->name('returns.store');

    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports');
});
