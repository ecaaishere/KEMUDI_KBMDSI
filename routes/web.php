<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\NotifikasiProkerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramKerjaController;
use Illuminate\Support\Facades\Route;

// =====================================
// AUTH (khusus tamu / belum login)
// =====================================
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/lupa-kata-sandi', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-kata-sandi', [AuthController::class, 'sendForgotPassword'])->name('password.email');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
});

// =====================================
// SUDAH LOGIN (Staff & Pengurus)
// =====================================
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // HALAMAN PROFIL
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profil/foto', [ProfileController::class, 'updatePhoto'])->name('profile.photo');

    // NOTIFIKASI PROGRAM KERJA
    Route::get('/notifikasi/{notifikasiProker}', [NotifikasiProkerController::class, 'show'])
        ->name('notifikasi.show');

    Route::post('/notifikasi/{notifikasiProker}/dibaca', [NotifikasiProkerController::class, 'markAsRead'])
        ->name('notifikasi.read');
});

// =====================================
// KHUSUS PENGURUS
// =====================================
Route::middleware(['auth', 'pengurus'])->group(function () {

    // MANAJEMEN PROGRAM KERJA
    Route::get('/manajemen-proker', [ProgramKerjaController::class, 'index'])
        ->name('program-kerja.index');

    Route::post('/manajemen-proker', [ProgramKerjaController::class, 'store'])
        ->name('program-kerja.store');

    Route::put('/manajemen-proker/{programKerja}', [ProgramKerjaController::class, 'update'])
        ->name('program-kerja.update');

    Route::delete('/manajemen-proker/{programKerja}', [ProgramKerjaController::class, 'destroy'])
        ->name('program-kerja.destroy');
});