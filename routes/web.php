<?php

use App\Http\Controllers\PengajuanController;
use Illuminate\Support\Facades\Route;

// Halaman utama sementara diarahkan ke Pengajuan LPJ / LAK.
// Kalau halaman Dashboard sudah ada, ganti dengan Route::get('/', ...) miliknya
// dan beri nama 'dashboard' supaya menu sidebar otomatis terhubung.
Route::redirect('/', '/pengajuan');

Route::resource('pengajuan', PengajuanController::class)->only(['index', 'store', 'update', 'destroy']);
Route::get('pengajuan/{pengajuan}/berkas', [PengajuanController::class, 'berkas'])->name('pengajuan.berkas');
Route::get('pengajuan/{pengajuan}/unduh', [PengajuanController::class, 'unduh'])->name('pengajuan.unduh');
