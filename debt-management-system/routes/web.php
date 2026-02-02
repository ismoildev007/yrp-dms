<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\CustomerController;
use App\Http\Controllers\Web\DebtController;
use Illuminate\Support\Facades\Route;

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require authentication)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Customers
    Route::resource('customers', CustomerController::class);

    // Debt operations
    Route::prefix('customers/{customer}/debt')->name('debt.')->group(function () {
        Route::post('/add', [DebtController::class, 'add'])->name('add');
        Route::post('/update', [DebtController::class, 'update'])->name('update');
        Route::post('/payment', [DebtController::class, 'payment'])->name('payment');
        Route::post('/calculate-preview', [DebtController::class, 'calculatePreview'])->name('calculate-preview');
    });
});
