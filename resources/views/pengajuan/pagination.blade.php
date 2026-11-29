{{-- Paginasi sederhana untuk daftar pengajuan. Dipanggil lewat $items->links('pengajuan.pagination') --}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Halaman" class="flex flex-wrap items-center justify-between gap-3 text-xs font-semibold">
        <p class="text-muted">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</p>

        <div class="flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="grid h-8 min-w-8 place-items-center rounded-[10px] bg-field px-3 text-[#b4bebe]">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="grid h-8 min-w-8 place-items-center rounded-[10px] bg-field px-3 text-body hover:brightness-95">Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-1 text-muted">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="grid h-8 min-w-8 place-items-center rounded-[10px] bg-primary text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="hidden h-8 min-w-8 place-items-center sm:grid rounded-[10px] bg-field text-body hover:brightness-95">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="grid h-8 min-w-8 place-items-center rounded-[10px] bg-field px-3 text-body hover:brightness-95">Berikutnya</a>
            @else
                <span class="grid h-8 min-w-8 place-items-center rounded-[10px] bg-field px-3 text-[#b4bebe]">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
