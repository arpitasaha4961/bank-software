<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BankAccountController;

Route::prefix('bank-accounts')->group(function () {
    Route::get('/', [BankAccountController::class, 'index']);        // List all
    Route::post('/', [BankAccountController::class, 'store']);       // Create
    Route::get('/{id}', [BankAccountController::class, 'show']);     // Show single
    Route::put('/{id}', [BankAccountController::class, 'update']);   // Update
    Route::delete('/{id}', [BankAccountController::class, 'destroy']); // Delete
});
