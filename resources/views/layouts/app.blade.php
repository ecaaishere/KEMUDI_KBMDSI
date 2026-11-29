{{-- KERANGKA UTAMA semua halaman (sidebar + topbar + area isi). --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f8fafc">
    <title>@yield('title', 'KEMUDI') · KBMDSI</title>

    {{-- Memuat CSS Tailwind + JS lewat Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-page font-sans text-ink antialiased">
    <div class="flex min-h-screen">
        {{-- Sidebar kiri (di layar kecil jadi menu geser) --}}
        @include('partials.sidebar')

        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar: kolom cari, lonceng, profil --}}
            @include('partials.topbar')

            {{-- Tempat isi halaman yang berbeda-beda --}}
            <main class="flex-1 px-4 pb-8 pt-6 lg:pb-[33px] lg:pl-[25px] lg:pr-6 lg:pt-[25px]">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
