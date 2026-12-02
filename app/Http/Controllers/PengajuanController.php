<?php

namespace App\Http\Controllers;

use App\Models\ProgramKerja;
use App\Http\Requests\StorePengajuanRequest;
use App\Http\Requests\UpdatePengajuanRequest;
use App\Models\Pengajuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * CRUD Pengajuan & Verifikasi LPJ / LAK.
 *
 *  index   (GET    /pengajuan)                 -> halaman: statistik + formulir + daftar status   [Read]
 *  store   (POST   /pengajuan)                 -> kirim pengajuan baru                            [Create]
 *  update  (PUT    /pengajuan/{id})            -> unggah ulang berkas perbaikan                   [Update]
 *  destroy (DELETE /pengajuan/{id})            -> batalkan / hapus pengajuan                      [Delete]
 *  berkas  (GET    /pengajuan/{id}/berkas)     -> pratinjau PDF di tab baru
 *  unduh   (GET    /pengajuan/{id}/unduh)      -> unduh PDF
 */
class PengajuanController extends Controller
{
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), Pengajuan::STATUS, true)
            ? $request->query('status')
            : null;

        $cari = trim((string) $request->query('q', ''));

        $items = Pengajuan::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($cari !== '', fn ($q) => $q->where('program_kerja', 'like', '%'.$cari.'%'))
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

            // Mengambil daftar Program Kerja langsung dari database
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

    public function store(StorePengajuanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $berkas = $request->file('berkas');

        // Mengambil data Program Kerja dari database
        $program = ProgramKerja::where('nama', $data['program_kerja'])
            ->firstOrFail();

        Pengajuan::create([
            'tipe' => $data['tipe'],
            'program_kerja' => $data['program_kerja'],

            // Mengambil departemen dari divisi Program Kerja
            'departemen' => $program->divisi,

            'tanggal_pelaksanaan' => $data['tanggal_pelaksanaan'],
            'ketua' => $data['ketua'],
            'keterangan' => $data['keterangan'] ?? null,
            'berkas_path' => $berkas->store('pengajuan'),
            'berkas_nama' => $berkas->getClientOriginalName(),
            'status' => 'verifikasi',
            'tahap' => 1,
        ]);

        return redirect()->route('pengajuan.index')
            ->with('sukses', 'Pengajuan berhasil dikirim dan masuk antrean verifikasi Sekum.');
    }

    public function update(UpdatePengajuanRequest $request, Pengajuan $pengajuan): RedirectResponse
    {
        abort_unless(
            $pengajuan->status === 'revisi',
            403,
            'Hanya pengajuan berstatus revisi yang bisa diunggah ulang.'
        );

        $berkas = $request->file('berkas');
        $lama = $pengajuan->berkas_path;

        $pengajuan->update([
            'berkas_path' => $berkas->store('pengajuan'),
            'berkas_nama' => $berkas->getClientOriginalName(),
            'status' => 'verifikasi',
            'catatan_penguji' => null,
            'catatan_revisi' => null,
        ]);

        if ($lama) {
            Storage::delete($lama);
        }

        return redirect()->route('pengajuan.index')
            ->with('sukses', 'Berkas perbaikan berhasil diunggah dan dikirim ulang untuk diverifikasi.');
    }

    public function destroy(Pengajuan $pengajuan): RedirectResponse
    {
        abort_unless(
            $pengajuan->bisaDihapus(),
            403,
            'Pengajuan yang sudah disahkan tidak dapat dihapus.'
        );

        if ($pengajuan->berkas_path) {
            Storage::delete($pengajuan->berkas_path);
        }

        $pengajuan->delete();

        return redirect()->route('pengajuan.index')
            ->with('sukses', 'Pengajuan berhasil dihapus.');
    }

    public function berkas(Pengajuan $pengajuan): StreamedResponse
    {
        $this->pastikanAda($pengajuan);

        return Storage::response(
            $pengajuan->berkas_path,
            $pengajuan->berkas_nama,
            ['Content-Type' => 'application/pdf']
        );
    }

    public function unduh(Pengajuan $pengajuan): StreamedResponse
    {
        $this->pastikanAda($pengajuan);

        return Storage::download(
            $pengajuan->berkas_path,
            $pengajuan->berkas_nama
        );
    }

    private function pastikanAda(Pengajuan $pengajuan): void
    {
        abort_unless(
            $pengajuan->berkas_path && Storage::exists($pengajuan->berkas_path),
            404,
            'Berkas tidak ditemukan.'
        );
    }
}
