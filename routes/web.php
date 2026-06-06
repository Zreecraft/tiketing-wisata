<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes - Wisata Ticket System
|--------------------------------------------------------------------------
*/

// ===== USER ROUTES =====
Route::get('/', [WisataController::class, 'index'])->name('landing');
Route::get('/booking/{wahana}', [WisataController::class, 'bookingForm'])->name('booking.form');
Route::post('/booking', [WisataController::class, 'storeBooking'])->name('booking.store');
Route::get('/booking/success/{code}', [WisataController::class, 'bookingSuccess'])->name('booking.success');

// ===== ADMIN ROUTES =====
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/scanner', [AdminController::class, 'scanner'])->name('scanner');
    Route::post('/scanner/validate', [AdminController::class, 'validateTicket'])->name('scanner.validate');
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::post('/transactions/{id}/print', [AdminController::class, 'printTicket'])->name('print');
});

// Auth routes (dari laravel/ui)
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
