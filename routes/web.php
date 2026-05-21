<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SaleController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/', fn () => redirect()->route('dashboard'));

    Route::get('/inventory/search', [CarController::class, 'search'])->name('cars.search');
    Route::resource('cars', CarController::class)->parameters([
        'cars' => 'car'
    ]);

    Route::resource('customers', CustomerController::class)->parameters([
        'customers' => 'customer'
    ]);

    Route::resource('sales', SaleController::class)->parameters([
        'sales' => 'sale'
    ]);
});
