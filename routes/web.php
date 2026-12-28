<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Registrasi
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'storeRegister'])
        ->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'storeLogin'])
        ->name('login.store');
});

// Halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

    Route::resource('transactions', TransactionController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('budgets', BudgetController::class);
    Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');
    Route::get('/reports/download-pdf', [ReportController::class, 'downloadPdf'])
    ->name('reports.downloadPdf');
    Route::get('/reports/download-excel', [ReportController::class, 'downloadExcel'])
    ->name('reports.downloadExcel');
    
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
