<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengajuanRequest;
use App\Http\Requests\UpdatePengajuanRequest;
use App\Models\Pengajuan;
use App\Models\ProgramKerja;
use App\Models\RiwayatRevisi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PengajuanController extends Controller
{
    /**
     * Menampilkan daftar pengajuan LPJ / LAK.
     */
    public function index(Request $request): View
    {
        $status = in_array(
            $request->query('status'),
            Pengajuan::STATUS,
            true
        ) ? $request->query('status') : null;

        $cari = trim((string) $request->query('q', ''));

        $items = Pengajuan::query()
            ->with('riwayatRevisi')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when(
                $cari !== '',
                fn ($q) => $q->where(
                    'program_kerja',
                    'like',
                    '%' . $cari . '%'
                )
            )
            ->terbaru()
            ->paginate(3)
            ->withQueryString();

        $jumlah = Pengajuan::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $hitung = [
            'semua' => (int) $jumlah->sum(),
            'verifikasi' => (int) ($jumlah['verifikasi'] ?? 0),
            'revisi' => (int) ($jumlah['revisi'] ?? 0),
            'selesai' => (int) ($jumlah['selesai'] ?? 0),
        ];

        return view('pengajuan.index', [
            'items' => $items,
            'hitung' => $hitung,
            'status' => $status,
            'cari' => $cari,

            'programs' => ProgramKerja::orderBy('nama')
                ->pluck('nama')
                ->toArray(),

            'default' => array_merge([
                'tipe' => 'lpj',
                'tanggal_pelaksanaan' => '',
                'ketua' => '',
                'keterangan' => '',
            ], config('kemudi.form_default', [])),
        ]);
    }

    /**
     * Membuat pengajuan baru.
     */
    public function store(
        StorePengajuanRequest $request
    ): RedirectResponse {

        $data = $request->validated();
        $berkas = $request->file('berkas');

        $program = ProgramKerja::where(
            'nama',
            $data['program_kerja']
        )->firstOrFail();

        $path = $berkas->store('pengajuan');

        try {
            Pengajuan::create([
                'tipe' => $data['tipe'],
                'program_kerja' => $data['program_kerja'],
                'departemen' => $program->divisi,
                'tanggal_pelaksanaan' => $data['tanggal_pelaksanaan'],
                'ketua' => $data['ketua'],
                'keterangan' => $data['keterangan'] ?? null,

                'berkas_path' => $path,
                'berkas_nama' => $berkas->getClientOriginalName(),

                'status' => 'verifikasi',
                'tahap' => 1,
                'tanggal_tahap' => [],
            ]);
        } catch (Throwable $e) {
            Storage::delete($path);
            throw $e;
        }

        return redirect()
            ->route('pengajuan.index')
            ->with(
                'sukses',
                'Pengajuan berhasil dikirim dan masuk antrean verifikasi Sekum.'
            );
    }

    /**
     * Mengunggah ulang PDF setelah pengajuan diminta revisi.
     */
    public function update(
        UpdatePengajuanRequest $request,
        Pengajuan $pengajuan
    ): RedirectResponse {

        abort_unless(
            $pengajuan->status === 'revisi',
            403,
            'Hanya pengajuan berstatus revisi yang bisa diunggah ulang.'
        );

        $berkas = $request->file('berkas');

        // Simpan PDF baru tanpa menghapus PDF lama.
        $pathBaru = $berkas->store('pengajuan');

        try {
            DB::transaction(function () use (
                $pengajuan,
                $berkas,
                $pathBaru
            ) {
                // Ambil riwayat revisi terbaru yang belum diunggah ulang.
                $riwayat = RiwayatRevisi::where(
                    'pengajuan_id',
                    $pengajuan->id
                )
                    ->whereNull('tanggal_upload_ulang')
                    ->latest('id')
                    ->lockForUpdate()
                    ->first();

                abort_unless(
                    $riwayat,
                    404,
                    'Riwayat revisi tidak ditemukan.'
                );

                // Simpan informasi dokumen baru pada riwayat.
                $riwayat->update([
                    'berkas_baru_path' => $pathBaru,
                    'tanggal_upload_ulang' => now(),
                ]);

                // Jadikan PDF baru sebagai dokumen aktif.
                // Tahap pengajuan tetap dipertahankan.
                $pengajuan->update([
                    'berkas_path' => $pathBaru,
                    'berkas_nama' => $berkas->getClientOriginalName(),

                    'status' => 'verifikasi',

                    'catatan_penguji' => null,
                    'catatan_revisi' => null,
                ]);
            });
        } catch (Throwable $e) {
            // Hapus file baru jika proses database gagal.
            Storage::delete($pathBaru);
            throw $e;
        }

        return redirect()
            ->route('pengajuan.index')
            ->with(
                'sukses',
                'Berkas perbaikan berhasil diunggah dan dikirim ulang untuk diverifikasi.'
            );
    }

    /**
     * Melanjutkan pengajuan ke tahap berikutnya.
     */
    public function lanjutTahap(
        Pengajuan $pengajuan
    ): RedirectResponse {

        abort_unless(
            $pengajuan->status === 'verifikasi',
            403,
            'Pengajuan ini tidak dapat dilanjutkan.'
        );

        $tahapSekarang = (int) $pengajuan->tahap;

        abort_unless(
            $tahapSekarang >= 1 && $tahapSekarang <= 4,
            403,
            'Tahapan pengajuan tidak valid.'
        );

        $tanggalTahap = $pengajuan->tanggal_tahap ?? [];

        // Catat tanggal penyelesaian tahap saat ini.
        $tanggalTahap[$tahapSekarang - 1] = now()->toDateString();

        // Jika sudah tahap 4, pengajuan selesai.
        if ($tahapSekarang === 4) {
            $pengajuan->update([
                'status' => 'selesai',
                'tanggal_tahap' => $tanggalTahap,
            ]);

            return redirect()
                ->route('pengajuan.index')
                ->with(
                    'sukses',
                    'Pengajuan berhasil diselesaikan.'
                );
        }

        // Lanjut ke tahap berikutnya.
        $pengajuan->update([
            'tahap' => $tahapSekarang + 1,
            'tanggal_tahap' => $tanggalTahap,
        ]);

        return redirect()
            ->route('pengajuan.index')
            ->with(
                'sukses',
                'Pengajuan berhasil dilanjutkan ke tahap berikutnya.'
            );
    }

    /**
     * Mengembalikan pengajuan untuk direvisi.
     * Berlaku pada seluruh tahap 1 sampai 4.
     */
    public function mintaRevisi(
        Request $request,
        Pengajuan $pengajuan
    ): RedirectResponse {

        abort_unless(
            $pengajuan->status === 'verifikasi' &&
            (int) $pengajuan->tahap >= 1 &&
            (int) $pengajuan->tahap <= 4,
            403,
            'Pengajuan tidak dapat direvisi.'
        );

        $data = $request->validate([
            'catatan_penguji' => [
                'required',
                'string',
                'max:255',
            ],

            'catatan_revisi' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        DB::transaction(function () use ($pengajuan, $data) {

            // Buat riwayat baru setiap kali revisi diminta.
            RiwayatRevisi::create([
                'pengajuan_id' => $pengajuan->id,
                'tahap' => $pengajuan->tahap,

                'catatan_penguji' => $data['catatan_penguji'],
                'catatan_revisi' => $data['catatan_revisi'],

                'berkas_lama_path' => $pengajuan->berkas_path,
                'berkas_baru_path' => null,

                'tanggal_revisi' => now(),
                'tanggal_upload_ulang' => null,
            ]);

            // Ubah status menjadi revisi.
            // Nomor tahap tidak diubah.
            $pengajuan->update([
                'status' => 'revisi',
                'catatan_penguji' => $data['catatan_penguji'],
                'catatan_revisi' => $data['catatan_revisi'],
            ]);
        });

        return redirect()
            ->route('pengajuan.index')
            ->with(
                'sukses',
                'Pengajuan berhasil dikembalikan untuk revisi.'
            );
    }

    /**
     * Melihat PDF pengajuan yang sedang aktif.
     */
    public function berkas(
        Pengajuan $pengajuan
    ): StreamedResponse {

        $this->pastikanAda($pengajuan->berkas_path);

        return Storage::response(
            $pengajuan->berkas_path,
            $pengajuan->berkas_nama,
            ['Content-Type' => 'application/pdf']
        );
    }

    /**
     * Mengunduh PDF pengajuan.
     */
    public function unduh(
        Pengajuan $pengajuan
    ): StreamedResponse {

        $this->pastikanAda($pengajuan->berkas_path);

        return Storage::download(
            $pengajuan->berkas_path,
            $pengajuan->berkas_nama
        );
    }

    /**
     * Melihat PDF lama atau PDF baru dari riwayat revisi.
     */
    public function berkasRiwayat(
        RiwayatRevisi $riwayat,
        string $jenis
    ): StreamedResponse {

        $path = match ($jenis) {
            'lama' => $riwayat->berkas_lama_path,
            'baru' => $riwayat->berkas_baru_path,
            default => abort(404),
        };

        $this->pastikanAda($path);

        return Storage::response(
            $path,
            basename($path),
            ['Content-Type' => 'application/pdf']
        );
    }

    /**
     * Menghapus pengajuan beserta seluruh file riwayatnya.
     */
    public function destroy(
        Pengajuan $pengajuan
    ): RedirectResponse {

        abort_unless(
            $pengajuan->bisaDihapus(),
            403,
            'Pengajuan yang sudah disahkan tidak dapat dihapus.'
        );

        $paths = collect([
            $pengajuan->berkas_path,
        ])
            ->merge(
                $pengajuan->riwayatRevisi()
                    ->get()
                    ->flatMap(fn ($r) => [
                        $r->berkas_lama_path,
                        $r->berkas_baru_path,
                    ])
            )
            ->filter()
            ->unique()
            ->values()
            ->all();

        DB::transaction(function () use ($pengajuan) {
            $pengajuan->delete();
        });

        // Hapus file hanya setelah penghapusan database berhasil.
        Storage::delete($paths);

        return redirect()
            ->route('pengajuan.index')
            ->with(
                'sukses',
                'Pengajuan berhasil dihapus.'
            );
    }

    /**
     * Memastikan dokumen tersedia.
     */
    private function pastikanAda(?string $path): void
    {
        abort_unless(
            $path && Storage::exists($path),
            404,
            'Berkas tidak ditemukan.'
        );
    }
}
