<?php

use App\Http\Controllers\Admin\FieldController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\FieldPublicController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lapangan/{field}', [FieldPublicController::class, 'show'])->name('fields.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Booking
    Route::get('/booking/create/{field}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('booking.show');
    Route::delete('/booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');

    // Payment
    Route::get('/booking/{booking}/payment', [\App\Http\Controllers\PaymentController::class, 'show'])->name('payment.show');
    Route::post('/booking/{booking}/payment', [\App\Http\Controllers\PaymentController::class, 'store'])->name('payment.store');
});

// ── Admin Routes ─────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('dashboard');

        // Manajemen Lapangan
        Route::resource('fields', FieldController::class)->except(['show']);
        Route::patch('fields/{field}/toggle-status', [FieldController::class, 'toggleStatus'])->name('fields.toggle-status');
        Route::delete('fields/{field}/photos/{photo}', [FieldController::class, 'deletePhoto'])->name('fields.delete-photo');

        // Manajemen Booking & Pembayaran
        Route::get('/bookings', [\App\Http\Controllers\Admin\AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [\App\Http\Controllers\Admin\AdminBookingController::class, 'show'])->name('bookings.show');
        Route::post('/bookings/{booking}/confirm', [\App\Http\Controllers\Admin\AdminBookingController::class, 'confirmPayment'])->name('bookings.confirm-payment');
        Route::post('/bookings/{booking}/reject', [\App\Http\Controllers\Admin\AdminBookingController::class, 'rejectPayment'])->name('bookings.reject-payment');
        Route::post('/bookings/{booking}/cancel', [\App\Http\Controllers\Admin\AdminBookingController::class, 'cancelBooking'])->name('bookings.cancel');

        // Keuangan & Laporan
        Route::get('/finance', [\App\Http\Controllers\Admin\FinanceController::class, 'index'])->name('finance.index');
        Route::get('/finance/export', [\App\Http\Controllers\Admin\ExportController::class, 'export'])->name('finance.export');
    });

require __DIR__.'/auth.php';
