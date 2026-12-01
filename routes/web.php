<?php

use App\Http\Controllers\KasTransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KasTransactionController::class, 'index'])->name('kas.index');
Route::post('/transaksi', [KasTransactionController::class, 'store'])->name('kas.store');
Route::put('/transaksi/{transaction}', [KasTransactionController::class, 'update'])->name('kas.update');
Route::delete('/transaksi/{transaction}', [KasTransactionController::class, 'destroy'])->name('kas.destroy');
