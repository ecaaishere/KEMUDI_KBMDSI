{{--
    Formulir "Ajukan Dokumen Baru" (Create).
    Mengirim POST ke PengajuanController@store (route pengajuan.store), dengan upload file PDF.
    Nilai awal diambil dari config/kemudi.php -> form_default; kalau validasi gagal, old() yang dipakai.
--}}
<section class="min-w-0 rounded-[20px] bg-white px-6 pb-6 pt-[26px] shadow-[0_1px_4px_rgba(19,27,46,0.05)]">
    <header class="flex items-center gap-[11px]">
        <span class="grid h-8 w-[25px] shrink-0 place-items-center rounded-lg bg-primary text-white">
            <x-icon name="file-plus" class="size-4" />
        </span>
        <div class="max-w-[240px]">
            <h2 class="text-lg font-semibold leading-6 text-ink">Formulir Ajukan Dokumen Baru</h2>
            <p class="text-xs leading-[18px] text-muted">Lengkapi data verifikasi pertanggungjawaban proker</p>
        </div>
    </header>

    <form method="POST" action="{{ route('pengajuan.store') }}" enctype="multipart/form-data" class="mt-[29px]" novalidate>
        @csrf

        {{-- Tipe instrumen --}}
        <fieldset>
            <legend class="mb-[3px] text-[13px] font-semibold leading-5 text-ink">Tipe Instrumen Dokumen <span class="text-danger">*</span></legend>
            <div class="grid grid-cols-2 gap-2 rounded-xl bg-field p-1">
                @foreach (['lpj' => 'LPJ Lengkap', 'lak' => 'LAK Program'] as $nilai => $teks)
                    <label class="cursor-pointer">
                        <input type="radio" name="tipe" value="{{ $nilai }}" class="sr-only" @checked(old('tipe', $default['tipe']) === $nilai)>
                        <span class="seg flex h-9 items-center justify-center gap-2 rounded-lg text-[15px] font-medium text-body transition [input:checked+&]:bg-white [input:checked+&]:font-semibold [input:checked+&]:text-primary [input:checked+&]:shadow-[0_1px_3px_rgba(19,27,46,0.08)]">
                            <span class="radio-ring"></span>{{ $teks }}
                        </span>
                    </label>
                @endforeach
            </div>
            @error('tipe') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
        </fieldset>

        {{-- Program kerja --}}
        <div class="mt-4">
            <label for="program_kerja" class="mb-[3px] block text-[13px] font-semibold leading-5 text-ink">Program Kerja Terdaftar <span class="text-danger">*</span></label>
            <div class="relative">
                <select id="program_kerja" name="program_kerja"
                    class="h-10 w-full appearance-none rounded-xl bg-field px-[13px] pr-10 text-xs text-body focus:outline-2 focus:outline-primary/50">

                    @forelse ($programs as $program)
                        <option value="{{ $program }}"
                            @selected(old('program_kerja', $programs[0] ?? '') === $program)>
                            {{ $program }}
                        </option>
                    @empty
                        <option value="">Belum ada program kerja</option>
                    @endforelse

                </select>
                <x-icon name="chevron" class="pointer-events-none absolute right-3.5 top-1/2 size-3.5 -translate-y-1/2 rotate-90 text-muted" />
            </div>
            @error('program_kerja') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
        </div>

        {{-- Tanggal + ketua --}}
        <div class="mt-4 grid gap-x-3 gap-y-4 sm:grid-cols-2">
            <div>
                <label for="tanggal_pelaksanaan" class="mb-[3px] block text-[13px] font-semibold leading-5 text-ink">Tanggal Pelaksanaan</label>
                <div class="relative">
                    <input id="tanggal_pelaksanaan" type="date" name="tanggal_pelaksanaan" value="{{ old('tanggal_pelaksanaan', $default['tanggal_pelaksanaan']) }}"
                           class="h-10 w-full rounded-xl bg-field px-[13px] text-xs text-body focus:outline-2 focus:outline-primary/50">
                </div>
                @error('tanggal_pelaksanaan') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="ketua" class="mb-[3px] block text-[13px] font-semibold leading-5 text-ink">Ketua Pelaksana / NIM</label>
                <input id="ketua" type="text" name="ketua" value="{{ old('ketua', $default['ketua']) }}" maxlength="120"
                       class="h-10 w-full rounded-xl bg-field px-[13px] text-xs text-body focus:outline-2 focus:outline-primary/50">
                @error('ketua') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Unggah berkas (bisa klik atau drag & drop; lihat resources/js/app.js) --}}
        <div class="mt-4">
            <p class="mb-[3px] text-[13px] font-semibold leading-5 text-ink">Berkas Laporan &amp; Bukti Keuangan <span class="text-danger">*</span></p>
            <label for="berkas" data-dropzone class="flex cursor-pointer flex-col items-center rounded-[20px] bg-zone px-5 py-5 text-center transition">
                <input id="berkas" type="file" name="berkas" accept="application/pdf,.pdf" class="sr-only">
                <span class="grid size-12 place-items-center rounded-full bg-[#dee9ed] text-primary">
                    <x-icon name="file-up" class="size-6" />
                </span>
                <span class="mt-[7px] text-sm font-semibold leading-[21px] text-ink">Tarik dan jatuhkan file dokumen di sini</span>
                <span class="mt-0.5 text-xs leading-[18px] text-muted">atau <span class="font-semibold text-primary underline">pilih dokumen PDF</span> dari komputer</span>
                <span data-dropzone-label class="mt-[11px] w-[123.5px] max-w-full break-words rounded-lg bg-lavender px-3 py-0.5 font-mono text-[11.5px] font-bold leading-[14px] text-body">.PDF (Maks. 25 MB)</span>
            </label>
            @error('berkas') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
        </div>

        {{-- Keterangan --}}
        <div class="mt-4">
            <label for="keterangan" class="mb-0.5 block text-[13px] font-semibold leading-5 text-ink">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="4" maxlength="2000"
                      class="block w-full resize-none rounded-xl bg-field px-[13px] py-[3px] text-xs leading-[18px] text-body focus:outline-2 focus:outline-primary/50">{{ old('keterangan', $default['keterangan']) }}</textarea>
            @error('keterangan') <p class="mt-1 text-xs font-medium text-danger">{{ $message }}</p> @enderror
        </div>

        <button type="submit"
                class="mt-[23px] flex h-10 w-full items-center justify-center gap-2 rounded-xl bg-primary text-sm font-semibold text-white transition hover:bg-[#005a3e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <x-icon name="send" class="size-[18px]" /> <span data-submit-label>Kirim Pengajuan LPJ</span>
        </button>
    </form>
</section>
