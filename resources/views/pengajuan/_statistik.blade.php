{{-- 3 kartu angka di atas. Data diambil dari $hitung (dihitung di controller dari tabel pengajuans). --}}
@php
    $stat = [
        [
            'label' => 'Disetujui DPA', 'angka' => $hitung['selesai'], 'icon' => 'badge-check',
            'iconBox' => 'bg-[#e6f0ed] text-primary', 'angkaClass' => 'text-ink', 'offset' => 'translate-y-1',
            'sub' => '100% Bebas Audit', 'subClass' => 'text-primary',
        ],
        [
            'label' => 'Peninjauan', 'angka' => $hitung['verifikasi'], 'icon' => 'hourglass',
            'iconBox' => 'bg-[#e9f0f1] text-teal', 'angkaClass' => 'text-ink', 'offset' => '',
            'sub' => 'Progres Berjalan', 'subClass' => 'text-teal',
        ],
        [
            'label' => 'Tindak Revisi', 'angka' => $hitung['revisi'], 'icon' => 'alert-square',
            'iconBox' => 'bg-[#f9e9e9] text-danger', 'angkaClass' => 'text-danger', 'offset' => '',
            'sub' => $hitung['revisi'] > 0 ? 'Mendesak' : null, 'subClass' => 'rounded bg-[#f9e9e9] px-2 py-0.5 text-danger',
        ],
    ];
@endphp

<section aria-label="Ringkasan" class="mt-[21px] grid gap-4 sm:grid-cols-3">
    @foreach ($stat as $s)
        <div class="relative min-h-[129px] rounded-2xl bg-white p-6 shadow-[0_1px_4px_rgba(19,27,46,0.05)]">
            <p class="mt-1 text-xs font-medium uppercase leading-5 tracking-[0.05em] text-muted">{{ $s['label'] }}</p>

            <div class="mt-[3px] flex items-baseline gap-2 {{ $s['offset'] }}">
                <span class="text-[38px] font-extrabold leading-[1.2] {{ $s['angkaClass'] }}">{{ $s['angka'] }}</span>
                @if ($s['sub'])
                    <span class="text-xs font-semibold {{ $s['subClass'] }}">{{ $s['sub'] }}</span>
                @endif
            </div>

            <span class="absolute right-6 top-6 grid size-10 place-items-center rounded-lg {{ $s['iconBox'] }}">
                <x-icon :name="$s['icon']" class="size-6" />
            </span>
        </div>
    @endforeach
</section>
