<?php

use App\Http\Controllers\ProgramKerjaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/manajemen-proker');
Route::get('/manajemen-proker', [ProgramKerjaController::class, 'index'])->name('program-kerja.index');
Route::post('/manajemen-proker', [ProgramKerjaController::class, 'store'])->name('program-kerja.store');
Route::put('/manajemen-proker/{programKerja}', [ProgramKerjaController::class, 'update'])->name('program-kerja.update');
Route::delete('/manajemen-proker/{programKerja}', [ProgramKerjaController::class, 'destroy'])->name('program-kerja.destroy');
