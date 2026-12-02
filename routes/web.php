
<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\KasTransactionController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\NotifikasiProkerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramKerjaController;
use Illuminate\Support\Facades\Route;

// =====================================
// AUTH (KHUSUS TAMU)
// =====================================
Route::middleware('guest')->group(function () {

    Route::get('/', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/lupa-kata-sandi', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/lupa-kata-sandi', [AuthController::class, 'sendForgotPassword'])
        ->name('password.email');

    Route::get('/daftar', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/daftar', [AuthController::class, 'register'])
        ->name('register.store');
});

// =====================================
// SUDAH LOGIN
// =====================================
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // =====================================
    // PENGAJUAN LPJ / LAK
    // =====================================

    Route::resource('pengajuan', PengajuanController::class)
        ->only([
            'index',
            'store',
            'update',
            'destroy',
        ]);

    // Melihat PDF aktif
    Route::get(
        'pengajuan/{pengajuan}/berkas',
        [PengajuanController::class, 'berkas']
    )->name('pengajuan.berkas');

    // Mengunduh PDF aktif
    Route::get(
        'pengajuan/{pengajuan}/unduh',
        [PengajuanController::class, 'unduh']
    )->name('pengajuan.unduh');

    // Melanjutkan tahap
    Route::post(
        'pengajuan/{pengajuan}/lanjut',
        [PengajuanController::class, 'lanjutTahap']
    )->name('pengajuan.lanjut');

    // Meminta revisi
    Route::post(
        'pengajuan/{pengajuan}/revisi',
        [PengajuanController::class, 'mintaRevisi']
    )->name('pengajuan.revisi');

    // Melihat PDF dari riwayat revisi
    Route::get(
        'riwayat-revisi/{riwayat}/{jenis}',
        [PengajuanController::class, 'berkasRiwayat']
    )->name('pengajuan.riwayat.berkas');

    // =====================================
    // KAS
    // =====================================

    Route::get('/kas', [KasTransactionController::class, 'index'])
        ->name('kas.index');

    Route::post('/transaksi', [KasTransactionController::class, 'store'])
        ->name('kas.store');

    Route::put('/transaksi/{transaction}', [KasTransactionController::class, 'update'])
        ->name('kas.update');

    Route::delete('/transaksi/{transaction}', [KasTransactionController::class, 'destroy'])
        ->name('kas.destroy');

    // =====================================
    // PROFIL
    // =====================================

    Route::get('/profil', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::put('/profil', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

    Route::post('/profil/foto', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo');

    // =====================================
    // NOTIFIKASI PROKER
    // =====================================

    Route::get(
        '/notifikasi/{notifikasiProker}',
        [NotifikasiProkerController::class, 'show']
    )->name('notifikasi.show');

    Route::post(
        '/notifikasi/{notifikasiProker}/dibaca',
        [NotifikasiProkerController::class, 'markAsRead']
    )->name('notifikasi.read');
});

// =====================================
// KHUSUS PENGURUS
// =====================================
Route::middleware(['auth', 'pengurus'])->group(function () {

    Route::get(
        '/manajemen-proker',
        [ProgramKerjaController::class, 'index']
    )->name('program-kerja.index');

    Route::post(
        '/manajemen-proker',
        [ProgramKerjaController::class, 'store']
    )->name('program-kerja.store');

    Route::put(
        '/manajemen-proker/{programKerja}',
        [ProgramKerjaController::class, 'update']
    )->name('program-kerja.update');

    Route::delete(
        '/manajemen-proker/{programKerja}',
        [ProgramKerjaController::class, 'destroy']
    )->name('program-kerja.destroy');
});
