@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-ink">Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">
                Ringkasan aktivitas dan informasi KEMUDI.
            </p>
        </div>
    </div>

    {{-- STATISTIK UTAMA --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- TOTAL PROKER --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Program Kerja</p>
            <p class="mt-3 text-3xl font-bold text-ink">
                {{ $totalPrograms }}
            </p>
            <p class="mt-2 text-xs text-slate-500">
                {{ $activePrograms }} belum selesai ·
                {{ $completedPrograms }} selesai
            </p>
        </div>

        {{-- RATA-RATA PROGRES --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Rata-rata Progres</p>
            <p class="mt-3 text-3xl font-bold text-ink">
                {{ $averageProgress }}%
            </p>
            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                <div
                    class="h-full rounded-full bg-blue-500"
                    style="width: {{ min(100, max(0, $averageProgress)) }}%">
                </div>
            </div>
        </div>

        {{-- TOTAL PENGAJUAN --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Pengajuan LPJ/LAK</p>
            <p class="mt-3 text-3xl font-bold text-ink">
                {{ $totalPengajuan }}
            </p>
            <p class="mt-2 text-xs text-slate-500">
                {{ $pengajuanVerifikasi }} verifikasi ·
                {{ $pengajuanRevisi }} revisi ·
                {{ $pengajuanSelesai }} selesai
            </p>
        </div>

        {{-- SALDO KAS --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Saldo Kas</p>
            <p class="mt-3 text-2xl font-bold text-ink">
                Rp{{ number_format($balance, 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-slate-500">
                Pemasukan dan pengeluaran tercatat
            </p>
        </div>

    </div>

    {{-- RINGKASAN KAS --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Pemasukan</p>
            <p class="mt-2 text-xl font-bold text-emerald-600">
                Rp{{ number_format($income, 0, ',', '.') }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Pengeluaran</p>
            <p class="mt-2 text-xl font-bold text-rose-600">
                Rp{{ number_format($expense, 0, ',', '.') }}
            </p>
        </div>

    </div>

    {{-- PROGRAM KERJA TERBARU --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="font-bold text-ink">Program Kerja Terbaru</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Daftar program kerja yang terakhir ditambahkan.
                </p>
            </div>

            @if(auth()->user()?->role === 'pengurus' && Route::has('program-kerja.index'))
                <a href="{{ route('program-kerja.index') }}"
                   class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                    Lihat semua
                </a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Program Kerja</th>
                        <th class="px-5 py-3">Divisi</th>
                        <th class="px-5 py-3">PIC</th>
                        <th class="px-5 py-3">Progres</th>
                        <th class="px-5 py-3">Status LPJ</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($programs as $program)
                        <tr>
                            <td class="px-5 py-4 font-semibold text-ink">
                                {{ $program->nama }}
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $program->divisi }}
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $program->pic }}
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $progress = min(100, max(0, (int) $program->progres));
                                @endphp

                                <div class="flex items-center gap-2">
                                    <div class="h-2 w-20 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full bg-blue-500"
                                             style="width: {{ $progress }}%">
                                        </div>
                                    </div>
                                    <span class="text-xs text-slate-600">
                                        {{ $progress }}%
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $program->status_lpj ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-400">
                                Belum ada data program kerja.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PENGAJUAN TERBARU --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="font-bold text-ink">Pengajuan LPJ/LAK Terbaru</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Ringkasan pengajuan yang terakhir diperbarui.
                </p>
            </div>

            @if(Route::has('pengajuan.index'))
                <a href="{{ route('pengajuan.index') }}"
                   class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                    Lihat semua
                </a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Jenis</th>
                        <th class="px-5 py-3">Program Kerja</th>
                        <th class="px-5 py-3">Ketua</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($pengajuans as $pengajuan)
                        <tr>
                            <td class="px-5 py-4 font-semibold text-ink">
                                {{ strtoupper($pengajuan->tipe) }}
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $pengajuan->program_kerja }}
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $pengajuan->ketua }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                                    {{ ucfirst($pengajuan->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-slate-400">
                                Belum ada data pengajuan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
