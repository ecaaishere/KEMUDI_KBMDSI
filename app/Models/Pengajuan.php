<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Pengajuan extends Model
{
    public const STATUS = ['verifikasi', 'revisi', 'selesai'];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tanggal_pelaksanaan' => 'date',
            'tanggal_tahap' => 'array',
        ];
    }

    /** Urutan tampilan: yang paling baru diperbarui di atas. */
    public function scopeTerbaru(Builder $query): Builder
    {
        return $query->latest('updated_at')->latest('id');
    }

    public function bisaDihapus(): bool
    {
        return $this->status !== 'selesai';
    }

    /** Teks kecil di kanan atas kartu. */
    public function keteranganWaktu(): string
    {
        if ($this->status === 'revisi') {
            $lalu = Carbon::parse($this->updated_at)
                ->locale('id')
                ->diffForHumans();

            return 'Diperbarui '.str_replace(' yang lalu', ' lalu', $lalu);
        }

        $dibuat = Carbon::parse($this->created_at)->locale('id');

        if ($dibuat->isToday()) {
            $hari = 'Hari ini';
        } elseif ($dibuat->isYesterday()) {
            $hari = 'Kemarin';
        } else {
            $hari = $dibuat->translatedFormat('d M Y');
        }

        return 'Diajukan '.$hari.', '.$dibuat->format('H:i');
    }

    /**
     * Daftar 4 langkah verifikasi untuk stepper di kartu.
     * Tiap elemen: no, nama, state, sub, tebal.
     */
    public function langkah(): array
    {
        // Nama tahap default jika config kemudi.tahap belum tersedia
        $namaDefault = [
            'Verifikasi Berkas',
            'Audit Nota',
            'Telaah',
            'Sidang Pleno',
        ];

        // Ambil konfigurasi tahap jika tersedia
        $namaConfig = config('kemudi.tahap');

        // Pastikan selalu tersedia array dengan 4 elemen
        $nama = is_array($namaConfig)
            ? array_replace($namaDefault, array_values($namaConfig))
            : $namaDefault;

        $tahap = max(1, min(4, (int) $this->tahap));
        $tanggal = $this->tanggal_tahap ?? [];
        $hasil = [];

        for ($i = 1; $i <= 4; $i++) {
            $item = [
                'no' => $i,
                'nama' => $nama[$i - 1],
                'state' => 'pending',
                'sub' => 'Menunggu',
                'tebal' => false,
            ];

            if ($this->status === 'selesai') {
                $item['state'] = 'done';

                $item['sub'] = $i === 4
                    ? 'SK Sah'
                    : (
                        isset($tanggal[$i - 1])
                            ? Carbon::parse($tanggal[$i - 1])
                                ->locale('id')
                                ->translatedFormat('d M Y')
                            : 'Disetujui'
                    );

                $item['tebal'] = $i === 4;

            } elseif ($this->status === 'revisi') {

                if ($i < $tahap) {
                    $item['state'] = 'done';
                    $item['sub'] = 'Terverifikasi';

                } elseif ($i === $tahap) {
                    $item['state'] = 'error';
                    $item['sub'] = 'Revisi '.[
                        'Berkas',
                        'Nota',
                        'Telaah',
                        'Sidang'
                    ][$i - 1];

                } elseif ($i === $tahap + 1) {
                    $item['sub'] = 'Tertunda';
                }

            } else { // verifikasi

                if ($i < $tahap) {
                    $item['state'] = 'done';
                    $item['sub'] = [
                        'Disetujui',
                        'Audit Lolos',
                        'Rekomendasi'
                    ][$i - 1];

                } elseif ($i === $tahap) {
                    $item['state'] = 'current';
                    $item['sub'] = [
                        'Verifikasi',
                        'Audit Nota',
                        'Telaah',
                        'Sidang Pleno'
                    ][$i - 1];

                    $item['tebal'] = true;
                }
            }

            $hasil[] = $item;
        }

        return $hasil;
    }
}
