<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Pengajuan extends Model
{
    public const STATUS = [
        'verifikasi',
        'revisi',
        'selesai',
    ];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tanggal_pelaksanaan' => 'date',
            'tanggal_tahap' => 'array',
        ];
    }

    /**
     * Relasi ke seluruh riwayat revisi.
     */
    public function riwayatRevisi(): HasMany
    {
        return $this->hasMany(RiwayatRevisi::class)
            ->latest('id');
    }

    /**
     * Urutan pengajuan terbaru.
     */
    public function scopeTerbaru(Builder $query): Builder
    {
        return $query->latest('updated_at')
            ->latest('id');
    }

    /**
     * Pengajuan selesai tidak dapat dihapus.
     */
    public function bisaDihapus(): bool
    {
        return $this->status !== 'selesai';
    }

    /**
     * Informasi waktu pada kartu pengajuan.
     */
    public function keteranganWaktu(): string
    {
        if ($this->status === 'revisi') {
            $lalu = Carbon::parse($this->updated_at)
                ->locale('id')
                ->diffForHumans();

            return 'Diperbarui ' .
                str_replace(' yang lalu', ' lalu', $lalu);
        }

        $dibuat = Carbon::parse($this->created_at)
            ->locale('id');

        if ($dibuat->isToday()) {
            $hari = 'Hari ini';
        } elseif ($dibuat->isYesterday()) {
            $hari = 'Kemarin';
        } else {
            $hari = $dibuat->translatedFormat('d M Y');
        }

        return 'Diajukan ' . $hari . ', ' .
            $dibuat->format('H:i');
    }

    /**
     * Daftar empat langkah verifikasi.
     */
    public function langkah(): array
    {
        $namaDefault = [
            'Verifikasi Berkas',
            'Audit Nota',
            'Telaah',
            'Sidang Pleno',
        ];

        $namaConfig = config('kemudi.tahap');

        $nama = is_array($namaConfig)
            ? array_replace(
                $namaDefault,
                array_values($namaConfig)
            )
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

            // STATUS SELESAI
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

            // STATUS REVISI
            } elseif ($this->status === 'revisi') {

                if ($i < $tahap) {

                    $item['state'] = 'done';
                    $item['sub'] = 'Terverifikasi';

                } elseif ($i === $tahap) {

                    $item['state'] = 'error';

                    $item['sub'] = 'Revisi ' . [
                        'Berkas',
                        'Nota',
                        'Telaah',
                        'Sidang',
                    ][$i - 1];

                } elseif ($i === $tahap + 1) {

                    $item['sub'] = 'Tertunda';
                }

            // STATUS VERIFIKASI
            } else {

                if ($i < $tahap) {

                    $item['state'] = 'done';

                    $item['sub'] = [
                        'Disetujui',
                        'Audit Lolos',
                        'Rekomendasi',
                    ][$i - 1];

                } elseif ($i === $tahap) {

                    $item['state'] = 'current';

                    $item['sub'] = [
                        'Verifikasi',
                        'Audit Nota',
                        'Telaah',
                        'Sidang Pleno',
                    ][$i - 1];

                    $item['tebal'] = true;
                }
            }

            $hasil[] = $item;
        }

        return $hasil;
    }
}
