
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramKerjaController;
use App\Http\Controllers\NotifikasiProkerController;

// Halaman utama bawaan
Route::get('/', function () {
    return view('welcome');
});

// =====================================
// MANAJEMEN PROGRAM KERJA
// =====================================

Route::get('/manajemen-proker', [ProgramKerjaController::class, 'index'])
    ->name('program-kerja.index');

Route::post('/manajemen-proker', [ProgramKerjaController::class, 'store'])
    ->name('program-kerja.store');

Route::put('/manajemen-proker/{programKerja}', [ProgramKerjaController::class, 'update'])
    ->name('program-kerja.update');

Route::delete('/manajemen-proker/{programKerja}', [ProgramKerjaController::class, 'destroy'])
    ->name('program-kerja.destroy');

// =====================================
// NOTIFIKASI PROGRAM KERJA
// =====================================

Route::get('/notifikasi/{notifikasiProker}', [NotifikasiProkerController::class, 'show'])
    ->name('notifikasi.show');

Route::post('/notifikasi/{notifikasiProker}/dibaca', [NotifikasiProkerController::class, 'markAsRead'])
    ->name('notifikasi.read');
