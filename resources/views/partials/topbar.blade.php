{{--
    Bar atas (hamburger di HP + cari + notifikasi + profil + logout).
    Di-include oleh layouts/app.blade.php.

    Kolom pencarian menyesuaikan halaman:
    - Kas & Keuangan: mencari transaksi menggunakan parameter ?search=
    - Pengajuan: mencari nama program kerja menggunakan parameter ?q=
--}}

@php
    $isKasPage = request()->routeIs('kas.*');
@endphp

<header class="sticky top-0 z-20 flex h-14 items-center justify-between gap-3 border-b border-line bg-white px-4 lg:pl-[29px] lg:pr-[21px]">

    {{-- Bagian kiri: hamburger dan pencarian --}}
    <div class="flex min-w-0 flex-1 items-center gap-3">

        {{-- Tombol hamburger untuk layar kecil --}}
        <button
            type="button"
            data-sidebar-toggle
            aria-label="Buka menu"
            class="-ml-1 flex size-8 shrink-0 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 lg:hidden"
        >
            <svg
                class="size-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                aria-hidden="true"
            >
                <path d="M4 7h16M4 12h16M4 17h16"/>
            </svg>
        </button>

        {{-- Kolom pencarian --}}
        <form
            method="GET"
            action="{{ $isKasPage ? route('kas.index') : route('pengajuan.index') }}"
            class="w-full max-w-[202px]"
        >
            <label class="flex h-[29px] w-full items-center gap-[11px] rounded-[10px] border border-[#dbe3ee] bg-[#f8fafc] px-3 text-slate-400 focus-within:border-primary">

                <x-icon name="search" class="size-3.5 shrink-0" />

                <input
                    type="search"
                    name="{{ $isKasPage ? 'search' : 'q' }}"
                    value="{{ $isKasPage ? request('search') : request('q') }}"
                    placeholder="{{ $isKasPage ? 'Cari transaksi kas...' : 'Cari program kerja...' }}"
                    class="w-full min-w-0 bg-transparent text-xs text-ink placeholder:text-[#9ca3af] focus:outline-none"
                >

            </label>

            {{-- Mempertahankan filter ketika mencari transaksi Kas --}}
            @if($isKasPage)
                <input
                    type="hidden"
                    name="period"
                    value="{{ request('period', '2026-05') }}"
                >

                <input
                    type="hidden"
                    name="type"
                    value="{{ request('type') }}"
                >
            @endif
        </form>
    </div>

    {{-- Bagian kanan: notifikasi, profil, dan logout --}}
    <div class="flex shrink-0 items-center gap-3 sm:gap-[22px]">

        {{-- Tombol notifikasi --}}
        <button
            type="button"
            class="relative text-slate-500 hover:text-ink"
            aria-label="Notifikasi"
        >
            <x-icon name="bell" class="size-4" />

            <span class="absolute -right-px -top-px size-[5px] rounded-full bg-[#f43f5e]"></span>
        </button>

        {{-- Garis pemisah --}}
        <span class="hidden h-[22px] w-px bg-[#e2e8f0] sm:block"></span>

        {{-- Profil pengguna --}}
        <div class="flex items-center gap-2 sm:-ml-[3px]">

            <img
                src="{{ asset($user['avatar']) }}"
                alt="{{ $user['nama'] }}"
                class="size-5 rounded-full bg-slate-200 object-cover"
            >

            <span class="hidden text-[11px] font-bold text-ink sm:block">
                {{ $user['nama'] }}
            </span>

        </div>

        {{-- Tombol logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                title="Logout"
                aria-label="Logout"
                class="flex items-center gap-1.5 rounded-lg px-2 py-1.5 text-xs font-semibold text-red-500 transition hover:bg-red-50 hover:text-red-600"
            >
                <svg
                    class="size-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <path d="M16 17l5-5-5-5"/>
                    <path d="M21 12H9"/>
                </svg>

                <span class="hidden sm:block">Logout</span>
            </button>
        </form>

    </div>
</header>