{{--
    Halaman Pengajuan & Verifikasi LPJ / LAK.
    Variabel dari PengajuanController:
    $items, $hitung, $status, $cari, $programs, $default
--}}

@extends('layouts.app')

@section('title', 'Pengajuan LPJ / LAK')

@section('content')

    {{-- JUDUL HALAMAN --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

        <div class="max-w-[600px]">

            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs leading-4 text-muted">
                <span>KEMUDI</span>
                <span aria-hidden="true" class="text-[10px]">›</span>
                <span class="font-semibold text-primary">Pengajuan LPJ / LAK</span>
            </nav>

            <h1 class="mt-[5px] text-[19.5px] font-bold leading-7 text-ink">
                Pengajuan &amp; Verifikasi LPJ / LAK
            </h1>

            <p class="mt-1 text-sm leading-[22px] text-body">
                Kanal digital resmi penyampaian Laporan Pertanggungjawaban (LPJ) &amp; Lembar Aktivitas Kegiatan (LAK) terintegrasi verifikasi DPA, Bendahara Umum, dan Ketua Himpunan.
            </p>

        </div>

        <div class="flex flex-wrap gap-2 lg:mt-3">

            <a
                href="{{ asset('docs/template-buku-panduan.pdf') }}"
                target="_blank"
                rel="noopener"
                class="inline-flex h-10 items-center gap-2 rounded-xl bg-lavender px-3.5 text-sm font-semibold text-teal transition hover:brightness-95"
            >
                <x-icon name="download-circle" class="size-[18px]" />
                Template Buku Panduan
            </a>

            <a
                href="{{ asset('docs/sop-dpa-terverifikasi.pdf') }}"
                target="_blank"
                rel="noopener"
                class="inline-flex h-10 items-center gap-2 rounded-xl bg-teal px-4 text-sm font-semibold text-white transition hover:brightness-110"
            >
                <x-icon name="shield-check" class="size-[18px]" />
                SOP DPA Terverifikasi
            </a>

        </div>

    </div>

    {{-- PESAN SUKSES --}}
    @if (session('sukses'))

        <div
            role="status"
            class="mt-4 flex items-center gap-2 rounded-xl bg-[#e6f0ed] px-4 py-3 text-xs font-semibold text-primary"
        >
            <x-icon name="badge-check" class="size-4 shrink-0" />
            {{ session('sukses') }}
        </div>

    @endif

    {{-- PESAN ERROR --}}
    @if ($errors->any() && ! $errors->hasAny([
        'tipe',
        'program_kerja',
        'tanggal_pelaksanaan',
        'ketua',
        'berkas',
        'keterangan'
    ]))

        <div
            role="alert"
            class="mt-4 rounded-xl bg-[#faecef] px-4 py-3 text-xs font-semibold text-danger-dark"
        >
            {{ $errors->first() }}
        </div>

    @endif

    {{-- STATISTIK --}}
    @include('pengajuan._statistik')

    {{-- FORM DAN RIWAYAT --}}
    <div class="mt-[18px] grid grid-cols-[minmax(0,1fr)] items-start gap-6 xl:grid-cols-[minmax(0,488fr)_minmax(0,692fr)]">

        @include('pengajuan._form')

        @include('pengajuan._riwayat')

    </div>

@endsection
