{{--
    Panel "Status Alur Berjenjang & Riwayat" (Read + filter tab + paginasi).
    Variabel: $items (paginasi), $hitung, $status (filter aktif), $cari
--}}
@php
    // [kunci filter, baris 1, baris 2, jumlah]
    $tabs = [
        [null,         'Semua',      '('.$hitung['semua'].')'],
        ['verifikasi', 'Verifikasi', 'DPA ('.$hitung['verifikasi'].')'],
        ['revisi',     'Revisi',     '('.$hitung['revisi'].')'],
        ['selesai',    'Selesai',    '('.$hitung['selesai'].')'],
    ];
@endphp

<section class="min-w-0 rounded-[20px] bg-white px-6 pb-[33px] pt-[26px] shadow-[0_1px_4px_rgba(19,27,46,0.05)]">
    <header class="flex flex-wrap items-center justify-between gap-x-6 gap-y-4">
        <div class="flex items-center gap-3">
            <span class="grid h-8 w-[18px] shrink-0 place-items-center rounded-md bg-teal text-white">
                <x-icon name="trend" class="size-3.5" />
            </span>
            <div class="max-w-[175px]">
                <h2 class="text-lg font-semibold leading-6 text-ink">Status Alur Berjenjang &amp; Riwayat</h2>
                <p class="text-xs leading-[18px] text-muted">Pantau disposisi pengesahan lembar pertanggungjawaban</p>
            </div>
        </div>

        {{-- Tab filter: ?status=verifikasi|revisi|selesai --}}
        <nav aria-label="Filter status" class="grid w-[280px] max-w-full grid-cols-4 rounded-xl bg-field p-1">
            @foreach ($tabs as [$kunci, $baris1, $baris2])
                @php
                    $aktif = $status === $kunci;
                    $warna = $aktif ? 'bg-white font-bold text-primary shadow-[0_1px_3px_rgba(19,27,46,0.08)]'
                        : ($kunci === 'revisi' ? 'font-semibold text-danger' : 'font-medium text-muted');
                @endphp
                <a href="{{ route('pengajuan.index', array_filter(['status' => $kunci, 'q' => $cari])) }}"
                   @if ($aktif) aria-current="page" @endif
                   class="flex min-h-9 flex-col items-center justify-center rounded-lg px-1 py-0.5 text-center text-xs leading-[14px] transition {{ $warna }}">
                    <span>{{ $baris1 }}</span><span>{{ $baris2 }}</span>
                </a>
            @endforeach
        </nav>
    </header>

    <div class="mt-6 space-y-4">
        @forelse ($items as $p)
            @include('pengajuan._item', ['p' => $p])
        @empty
            <p class="rounded-2xl bg-panel px-4 py-10 text-center text-sm text-muted">
                Belum ada pengajuan{{ $cari !== '' ? ' untuk "'.$cari.'"' : '' }}.
            </p>
        @endforelse
    </div>

    @if ($items->hasPages())
        <div class="mt-6">{{ $items->links('pengajuan.pagination') }}</div>
    @endif
</section>
