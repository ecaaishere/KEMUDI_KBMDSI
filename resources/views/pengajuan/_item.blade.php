{{--
    Satu kartu pengajuan: badge status, judul, stepper 4 tahap, dan aksi sesuai status.
    Variabel: $p (App\Models\Pengajuan)
      - revisi     : catatan penguji + Pratinjau / Unggah Ulang Perbaikan (Update) / Hapus
      - verifikasi : jadwal sidang + Lihat Berkas Lengkap / Hapus
      - selesai    : bebas tanggungan + Unduh Berkas Bertanda Tangan
--}}
@php
    $badge = match ($p->status) {
        'revisi' => ['Perlu Tindak Revisi', 'bg-[#f2e3e9] text-danger'],
        'verifikasi' => ['Peninjauan DPA KBMDSI', 'bg-[#d7e3ea] text-teal'],
        default => ['Telah Disahkan Penuh DPA', 'bg-[#d2e3e4] text-primary'],
    };

    // Gaya tiap langkah: [lingkaran, label, teks kecil]
    $gayaLangkah = fn (array $s) => match ($s['state']) {
        'done' => ['bg-primary text-white', 'text-primary', match ($p->status) {
            'verifikasi' => 'text-primary', default => 'text-muted'}],
        'current' => ['bg-teal text-white', 'text-primary', 'text-teal'],
        'error' => ['bg-danger text-white', 'text-danger', 'text-danger'],
        default => ['bg-[#dfe6e6] text-[#b4bebe]', 'text-[#bcc6c6]', 'text-[#c3cccc]'],
    };

    $tombolSekunder = 'inline-flex h-8 items-center gap-1.5 rounded-[10px] px-4 text-xs font-semibold transition';
@endphp

<article class="rounded-2xl bg-panel p-4">
    {{-- Baris atas: badge status + waktu --}}
    <div class="flex flex-wrap items-start justify-between gap-x-3 gap-y-1.5">
        <span class="inline-flex h-[18px] shrink-0 items-center whitespace-nowrap rounded px-3 text-[11px] font-bold uppercase leading-none {{ $badge[1] }}">{{ $badge[0] }}</span>

        @if ($p->status === 'selesai')
            <span class="flex max-w-[92px] items-center gap-1.5 text-xs font-semibold leading-[14px] text-primary">
                <x-icon name="badge-check" class="size-[18px] shrink-0" /> Arsip Permanen
            </span>
        @else
            <span class="flex items-center gap-1.5 text-xs font-semibold text-muted">
                <x-icon name="clock" class="size-4 shrink-0" /> {{ $p->keteranganWaktu() }}
            </span>
        @endif
    </div>

    <h3 class="mt-[13px] text-lg font-semibold leading-[26px] text-ink">{{ $p->program_kerja }}</h3>
    <p class="text-xs leading-[18px] text-body">{{ $p->departemen }}</p>

    {{-- Stepper 4 tahap: Sekum, Bendum, Kahim, Komisi DPA --}}
    <ol class="mt-5 grid grid-cols-4 text-center">
        @foreach ($p->langkah() as $s)
            @php [$lingkaran, $label, $kecil] = $gayaLangkah($s); @endphp
            <li>
                <span class="mx-auto grid size-6 place-items-center rounded-full text-xs font-bold {{ $lingkaran }}">
                    @if ($s['state'] === 'done') <x-icon name="check" class="size-3" />
                    @elseif ($s['state'] === 'error') !
                    @else {{ $s['no'] }}
                    @endif
                </span>
                <p class="mt-1 text-xs font-semibold leading-4 tracking-[0.02em] {{ $label }}">{{ $s['no'] }}. {{ $s['nama'] }}</p>
                <p class="mt-1 text-[11px] leading-4 {{ $s['tebal'] && $s['state'] === 'done' ? 'text-primary' : $kecil }} {{ $s['tebal'] ? 'font-semibold' : '' }}">{{ $s['sub'] }}</p>
            </li>
        @endforeach
    </ol>

    {{-- ===== Bagian bawah menurut status ===== --}}
    @if ($p->status === 'revisi')
        @if ($p->catatan_revisi)
            <div class="mt-[18px] flex gap-2 rounded-xl bg-[#faecef] p-[11px] text-danger-dark">
                <x-icon name="triangle-alert" class="mt-px size-5 shrink-0" />
                <div class="max-w-[430px] text-xs leading-[17px]">
                    <p class="font-bold">Catatan Penguji {{ $p->catatan_penguji }}:</p>
                    <p>"{{ $p->catatan_revisi }}"</p>
                </div>
            </div>
        @endif

        <div class="mt-4 flex flex-wrap items-center justify-end gap-2">
            @include('pengajuan._hapus', ['p' => $p])

            @if ($p->berkas_path)
                <a href="{{ route('pengajuan.berkas', $p) }}" target="_blank" rel="noopener" class="{{ $tombolSekunder }} bg-lavender text-body hover:brightness-95">
                    <x-icon name="eye" class="size-4" /> Pratinjau
                </a>
            @endif

            {{-- Unggah ulang: pilih file -> formulir langsung terkirim (PUT) --}}
            <form method="POST" action="{{ route('pengajuan.update', $p) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <label class="{{ $tombolSekunder }} cursor-pointer bg-danger text-white hover:brightness-110 focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-danger">
                    <input type="file" name="berkas" accept="application/pdf,.pdf" class="sr-only" onchange="this.form.requestSubmit()">
                    <x-icon name="rotate" class="size-4" /> Unggah Ulang Perbaikan
                </label>
            </form>
        </div>
        @if ($errors->has('berkas') && old('_item') == $p->id)
            <p class="mt-1 text-right text-xs font-medium text-danger">{{ $errors->first('berkas') }}</p>
        @endif

    @elseif ($p->status === 'verifikasi')
        @if ($p->jadwal_sidang)
            <div class="mt-[18px] flex items-center gap-2.5 rounded-xl bg-[#ebeeff] px-[9px] py-[11px]">
                <x-icon name="users" class="size-4 shrink-0 text-teal" />
                <p class="max-w-[340px] text-xs leading-[17px] text-body">Dijadwalkan Sidang Komisi A Pengawasan: <strong class="font-semibold">{{ $p->jadwal_sidang }}</strong></p>
                @if ($p->lokasi_sidang)
                    <span class="ml-auto text-xs font-bold text-teal sm:mr-[55px]">{{ $p->lokasi_sidang }}</span>
                @endif
            </div>
        @endif

        <div class="mt-4 flex flex-wrap items-center justify-end gap-2">
            @include('pengajuan._hapus', ['p' => $p])

            @if ($p->berkas_path)
                <a href="{{ route('pengajuan.berkas', $p) }}" target="_blank" rel="noopener" class="{{ $tombolSekunder }} bg-teal text-white hover:brightness-110">
                    <x-icon name="file-text" class="size-4" /> Lihat Berkas Lengkap
                </a>
            @endif
        </div>

    @else
        <div class="mt-[18px] flex flex-wrap items-center justify-between gap-x-4 gap-y-3">
            <p class="flex max-w-[175px] items-center gap-2 text-xs leading-[18px] text-body">
                <span class="size-2 shrink-0 rounded-full bg-primary"></span> {{ $p->catatan_selesai ?? 'Bebas Tanggungan SPJ Kas Departemen' }}
            </p>
            @if ($p->berkas_path)
                <a href="{{ route('pengajuan.unduh', $p) }}" class="inline-flex min-h-8 w-[238px] max-w-full items-center justify-center gap-2 rounded-lg bg-primary px-3 py-0.5 text-center text-xs font-semibold leading-[14px] text-white transition hover:bg-[#005a3e]">
                    <x-icon name="download" class="size-4 shrink-0" /> Unduh Berkas Bertanda Tangan (PDF)
                </a>
            @endif
        </div>
    @endif
</article>
