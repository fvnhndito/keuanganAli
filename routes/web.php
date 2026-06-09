<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashAccountController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OpeningBalanceController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionCategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/ubah-kata-sandi', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/ubah-kata-sandi', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/laporan-bulanan', [ReportController::class, 'monthly'])->name('reports.monthly');

    Route::resource('users', UserController::class)
        ->except('show')
        ->middleware('role:admin_sistem');

    Route::resource('cash-accounts', CashAccountController::class)
        ->except('show')
        ->middleware('role:admin_sistem,bendahara');

    Route::resource('transaction-categories', TransactionCategoryController::class)
        ->except('show')
        ->middleware('role:admin_sistem,bendahara');

    Route::resource('opening-balances', OpeningBalanceController::class)
        ->except('show')
        ->middleware('role:admin_sistem,bendahara');

    Route::resource('transactions', TransactionController::class)
        ->except('show')
        ->middleware('role:admin_sistem,bendahara');
});
