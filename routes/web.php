<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BankAccountController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// ------------------------------
// Public Routes
// ------------------------------
Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ------------------------------
// Profile Routes (Auth Required)
// ------------------------------
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Authentication routes (login, register, logout)
require __DIR__.'/auth.php';


// ------------------------------
// Bank Account Routes (Auth Required)
// ------------------------------
Route::middleware('auth')->group(function () {

    Route::get('/bank-accounts', [BankAccountController::class, 'index'])
        ->name('bank-accounts.index');

    Route::get('/bank-accounts/create', [BankAccountController::class, 'create'])
        ->name('bank-accounts.create');

    Route::post('/bank-accounts', [BankAccountController::class, 'store'])
        ->name('bank-accounts.store');

    Route::get('/bank-accounts/{id}', [BankAccountController::class, 'show'])
        ->name('bank-accounts.show');

    Route::get('/bank-accounts/{id}/edit', [BankAccountController::class, 'edit'])
        ->name('bank-accounts.edit');

    Route::put('/bank-accounts/{id}', [BankAccountController::class, 'update'])
        ->name('bank-accounts.update');

    Route::delete('/bank-accounts/{id}', [BankAccountController::class, 'destroy'])
        ->name('bank-accounts.destroy');
});
