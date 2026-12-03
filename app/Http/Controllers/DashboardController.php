<?php

namespace App\Http\Controllers;

use App\Models\ProgramKerja;
use App\Models\Pengajuan;
use App\Models\KasTransaction;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Program Kerja
        $totalPrograms = ProgramKerja::count();

        $activePrograms = ProgramKerja::where('progres', '<', 100)
            ->count();

        $completedPrograms = ProgramKerja::where('progres', 100)
            ->count();

        $averageProgress = round(
            ProgramKerja::avg('progres') ?? 0
        );

        // Statistik Pengajuan LPJ/LAK
        $totalPengajuan = Pengajuan::count();

        $pengajuanVerifikasi = Pengajuan::where('status', 'verifikasi')
            ->count();

        $pengajuanRevisi = Pengajuan::where('status', 'revisi')
            ->count();

        $pengajuanSelesai = Pengajuan::where('status', 'selesai')
            ->count();

        // Statistik Kas
        $income = KasTransaction::where('type', 'in')->sum('amount');

        $expense = KasTransaction::where('type', 'out')->sum('amount');

        $balance = $income - $expense;

        // Empat Program Kerja Terbaru
        $programs = ProgramKerja::latest()
            ->take(4)
            ->get();

        // Empat Pengajuan Terbaru
        $pengajuans = Pengajuan::terbaru()
            ->take(4)
            ->get();

        return view('dashboard', compact(
            'totalPrograms',
            'activePrograms',
            'completedPrograms',
            'averageProgress',
            'totalPengajuan',
            'pengajuanVerifikasi',
            'pengajuanRevisi',
            'pengajuanSelesai',
            'income',
            'expense',
            'balance',
            'programs',
            'pengajuans'
        ));
    }
}
