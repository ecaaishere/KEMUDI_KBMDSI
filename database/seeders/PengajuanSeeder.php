<?php

namespace Database\Seeders;

use App\Models\Pengajuan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Data contoh: 18 pengajuan (1 revisi, 3 verifikasi, 14 selesai) supaya angka di
 * dashboard sama dengan desain. Tiap baris diberi file PDF placeholder agar tombol
 * "Pratinjau" dan "Unduh" langsung bisa dicoba.
 */
class PengajuanSeeder extends Seeder
{
    public function run(): void
    {
        Pengajuan::unguard();
        Pengajuan::query()->delete();
        Storage::disk('local')->deleteDirectory('pengajuan');

        $dept = config('kemudi.program_kerja');

        // 1. Revisi (tampil paling atas)
        $this->buat([
            'program_kerja' => 'Studi Banding Himpunan Informatika',
            'departemen' => 'Departemen Hubungan Eksternal & Kerjasama Antar Lembaga',
            'ketua' => 'Dimas Pratama - 21515012',
            'status' => 'revisi',
            'tahap' => 2,
            'catatan_penguji' => 'Bendum (M. Rayhan)',
            'catatan_revisi' => 'Lampirkan bukti transfer invoice sewa bus nomor kuitansi BND-402 dan sertakan materai 10.000 pada nota cetak akomodasi konsumsi.',
        ], now()->subHours(3), now()->subDays(2));

        // 2-4. Verifikasi
        $this->buat([
            'program_kerja' => 'DSI Informatics Expo & Tech Summit',
            'departemen' => 'Departemen Pengembangan Teknologi Informasi & Keilmuan',
            'ketua' => 'Fikri Haikal - 21515020',
            'status' => 'verifikasi',
            'tahap' => 4,
            'jadwal_sidang' => 'Jumat, 27 Maret 2026 (15.30 WIB)',
            'lokasi_sidang' => 'GKM Lt 4',
        ], now()->subDay()->setTime(14, 20), now()->subDay()->setTime(14, 20));

        $this->buat([
            'program_kerja' => 'Bina Desa & Digital Village Hackathon',
            'departemen' => $dept['Bina Desa & Digital Village Hackathon'],
            'ketua' => 'Rayhan Wicaksono - 21515044',
            'status' => 'verifikasi',
            'tahap' => 2,
        ], now()->subDays(6)->setTime(9, 10), now()->subDays(6)->setTime(9, 10));

        $this->buat([
            'program_kerja' => 'Latihan Keterampilan Mahasiswa (LKMM) 2026',
            'departemen' => $dept['Latihan Keterampilan Mahasiswa (LKMM) 2026'],
            'tipe' => 'lak',
            'ketua' => 'Anindya Putri - 21515031',
            'status' => 'verifikasi',
            'tahap' => 3,
        ], now()->subDays(7)->setTime(10, 45), now()->subDays(7)->setTime(10, 45));

        // 5. Selesai (kartu ke-3 di halaman pertama)
        $this->buat([
            'program_kerja' => 'Pelatihan Desain UI/UX & Software Usability Testing',
            'departemen' => 'Biro Media Kreatif, Informasi & Komunikasi Digital',
            'ketua' => 'Nadia Zhafira - 21515057',
            'status' => 'selesai',
            'tahap' => 4,
            'tanggal_tahap' => ['2026-03-21', '2026-03-22', '2026-03-23', '2026-03-24'],
            'catatan_selesai' => 'Bebas Tanggungan SPJ Kas Departemen',
        ], now()->subDays(4), now()->subDays(8));

        // 6-18. Selesai lainnya
        $nama = [
            'Seminar Nasional Transformasi Digital', 'Workshop Laravel untuk Pemula', 'Malam Keakraban Angkatan 2025',
            'Lomba Desain Poster Antar Kampus', 'Bakti Sosial Desa Binaan', 'Pelatihan Public Speaking',
            'Kunjungan Industri Startup Malang', 'Webinar Karier Teknologi Informasi', 'Pekan Olahraga dan Seni',
            'Penerimaan Anggota Baru', 'Diskusi Panel Keamanan Siber', 'Pelatihan Kepemimpinan Dasar', 'Donor Darah Kampus',
        ];
        foreach ($nama as $i => $judul) {
            $this->buat([
                'program_kerja' => $judul,
                'departemen' => array_values($dept)[$i % count($dept)],
                'tipe' => $i % 4 === 3 ? 'lak' : 'lpj',
                'ketua' => 'Ketua Pelaksana '.($i + 1).' - 215150'.str_pad((string) ($i + 10), 2, '0', STR_PAD_LEFT),
                'status' => 'selesai',
                'tahap' => 4,
                'tanggal_tahap' => ['2026-02-'.str_pad((string) (3 + $i), 2, '0', STR_PAD_LEFT), '2026-02-'.str_pad((string) (4 + $i), 2, '0', STR_PAD_LEFT), '2026-02-'.str_pad((string) (5 + $i), 2, '0', STR_PAD_LEFT), '2026-02-'.str_pad((string) (6 + $i), 2, '0', STR_PAD_LEFT)],
                'catatan_selesai' => 'Bebas Tanggungan SPJ Kas Departemen',
            ], now()->subDays(10 + $i), now()->subDays(20 + $i));
        }
    }

    private function buat(array $data, $diperbarui, $dibuat): void
    {
        $nama = 'LPJ-'.str($data['program_kerja'])->slug()->limit(40, '').'.pdf';
        $path = 'pengajuan/'.str()->random(20).'.pdf';
        Storage::disk('local')->put($path, $this->pdf($data['program_kerja']));

        Pengajuan::create($data + [
            'tipe' => 'lpj',
            'tanggal_pelaksanaan' => '2026-03-24',
            'keterangan' => 'Data contoh dari seeder.',
            'berkas_path' => $path,
            'berkas_nama' => $nama,
            'created_at' => $dibuat,
            'updated_at' => $diperbarui,
        ]);
    }

    /** PDF satu halaman paling sederhana (hanya judul) sebagai placeholder. */
    private function pdf(string $teks): string
    {
        $teks = preg_replace('/[^\x20-\x7E]/', '', $teks);
        $teks = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $teks);
        $isi = "BT /F1 16 Tf 60 780 Td (Dokumen contoh: {$teks}) Tj ET";

        $objek = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length '.strlen($isi)." >>\nstream\n{$isi}\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $out = "%PDF-1.4\n";
        $offset = [];
        foreach ($objek as $i => $o) {
            $offset[] = strlen($out);
            $out .= ($i + 1)." 0 obj\n{$o}\nendobj\n";
        }
        $xref = strlen($out);
        $out .= "xref\n0 ".(count($objek) + 1)."\n0000000000 65535 f \n";
        foreach ($offset as $o) {
            $out .= sprintf("%010d 00000 n \n", $o);
        }

        return $out.'trailer'."\n<< /Size ".(count($objek) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
    }
}
