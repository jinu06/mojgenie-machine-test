<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StatementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/statements', [StatementController::class, 'index'])->name('statements');
});

Route::controller(PaymentController::class)->middleware(['auth', 'verified'])->group(function () {
    Route::post('/deposit', 'deposit')->name('deposit');
    Route::post('/withdraw', 'withdraw')->name('withdraw');
    Route::post('/transfer', 'transfer')->name('transfer');
});

require __DIR__ . '/auth.php';
