{{--
    Sidebar kiri. Di-include oleh layouts/app.blade.php.
    - Layar besar (lg ke atas): menempel di kiri, lebar 259px.
    - Layar kecil: tersembunyi di luar layar, dibuka lewat tombol hamburger di topbar (lihat resources/js/app.js).
    Variabel $user diisi otomatis oleh AppServiceProvider.
--}}
@php
    // Daftar menu. 'href' => '#' berarti halamannya belum dibuat.
    // Menu "Dashboard" otomatis aktif/terhubung begitu route bernama 'dashboard' dibuat.
    $menu = [
        ['label' => 'Dashboard',           'icon' => 'grid',     'href' => Route::has('dashboard') ? route('dashboard') : '#', 'active' => request()->routeIs('dashboard')],
        ['label' => 'Manajemen Proker',    'icon' => 'calendar', 'href' => '#', 'active' => false, 'badge' => 12],
        ['label' => 'Kas & Keuangan',      'icon' => 'card',     'href' => '#', 'active' => false],
        ['label' => 'Pengajuan LPJ / LAK', 'icon' => 'document', 'href' => route('pengajuan.index'), 'active' => request()->routeIs('pengajuan.*')],
        ['label' => 'Halaman Profil',      'icon' => 'user',     'href' => '#', 'active' => false],
    ];
@endphp

{{-- Latar gelap saat menu terbuka di HP --}}
<div id="sidebar-overlay" data-sidebar-toggle class="fixed inset-0 z-30 hidden bg-ink/40 lg:hidden"></div>

<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 flex w-[259px] -translate-x-full flex-col justify-between border-r border-line bg-white px-5 pb-[21px] pt-[19px] transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:shrink-0 lg:translate-x-0">
    <div>
        {{-- Logo & nama kabinet. File gambar: public/images/logo.png --}}
        <div class="flex items-center gap-[7px] border-b border-[#f1f5f9] pb-[11px]">
            <img src="{{ asset('images/logo.png') }}" alt="Logo KEMUDI" class="size-[42px] rounded-xl object-cover">
            <div>
                <p class="text-[15px] font-extrabold leading-[18px] text-ink">KEMUDI</p>
                <p class="text-[10px] font-medium leading-[18px] text-slate-400">Kabinet Imaginera 2026/2027</p>
            </div>
        </div>

        <p class="mt-[18px] px-3 text-[11px] font-semibold uppercase leading-[14px] text-slate-400">Navigasi Utama</p>

        <nav class="mt-2 space-y-1.5">
            @foreach ($menu as $item)
                <a href="{{ $item['href'] }}"
                   @if ($item['active']) aria-current="page" @endif
                   class="flex h-8 items-center gap-2.5 rounded-[10px] px-[13px] text-xs font-semibold transition-colors
                          {{ $item['active'] ? 'bg-nav text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    <x-icon :name="$item['icon']" class="size-4 shrink-0 {{ $item['active'] ? 'text-white' : 'text-slate-400' }}" />
                    <span class="flex-1 truncate">{{ $item['label'] }}</span>

                    @isset($item['badge'])
                        <span class="flex h-5 min-w-6 items-center justify-center rounded-full bg-slate-100 px-[7px] text-[10px] font-semibold text-slate-500">{{ $item['badge'] }}</span>
                    @endisset
                </a>
            @endforeach
        </nav>
    </div>

    {{-- Kartu user di bawah sidebar. Foto: public/images/avatar.jpg --}}
    <div class="flex h-[50px] items-center gap-[11px] rounded-xl border border-slate-200 px-3.5">
        <img src="{{ asset($user['avatar']) }}" alt="{{ $user['nama'] }}" class="size-8 shrink-0 rounded-full bg-slate-200 object-cover">
        <div class="min-w-0">
            <p class="truncate text-[11px] font-bold leading-4 text-ink">{{ $user['nama'] }}</p>
            <p class="truncate text-[9px] font-medium leading-3 text-[#a1aec1]">{{ $user['jabatan'] }}</p>
        </div>
    </div>
</aside>
