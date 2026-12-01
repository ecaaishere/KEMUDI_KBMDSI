<?php

namespace Database\Seeders;

use App\Models\KasTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat user contoh
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Data contoh Pengajuan LPJ / LAK
        // Bisa dijalankan melalui PengajuanSeeder
        $this->call(PengajuanSeeder::class);

        // Data contoh transaksi kas
        $rows = [
            [
                'date' => '2026-05-24',
                'description' => 'Dana Sponsorship Bank Mandiri',
                'related_party' => 'Termin 1 TechExpo KBMDSI',
                'type' => 'in',
                'amount' => 2500000
            ],
            [
                'date' => '2026-05-21',
                'description' => 'Konsumsi Rapat Pleno 2',
                'related_party' => '32 Nasi Box Dapur Kirana x BPH',
                'type' => 'out',
                'amount' => 525000
            ],
            [
                'date' => '2026-05-18',
                'description' => 'Penyetoran Kas Pengurus Tahap 2',
                'related_party' => '14 Anggota PSDM & Humas',
                'type' => 'in',
                'amount' => 840000
            ],
            [
                'date' => '2026-05-12',
                'description' => 'Kertas HVS & Tinta Stempel',
                'related_party' => 'Gramedia Mall Olympic Garden',
                'type' => 'out',
                'amount' => 295000
            ],
            [
                'date' => '2026-05-10',
                'description' => 'Iuran Kas Pengurus Tahap 1',
                'related_party' => '41 dari 50 pengurus KBMDSI',
                'type' => 'in',
                'amount' => 2460000
            ],
            [
                'date' => '2026-05-08',
                'description' => 'Dana Usaha & Sponsorship',
                'related_party' => 'Danus KBMDSI',
                'type' => 'in',
                'amount' => 200000
            ],
            [
                'date' => '2026-05-06',
                'description' => 'Operasional dan ATK',
                'related_party' => 'Kebutuhan administrasi',
                'type' => 'out',
                'amount' => 420000
            ],
            [
                'date' => '2026-05-03',
                'description' => 'Konsumsi Rapat Koordinasi',
                'related_party' => 'Rapat internal KBMDSI',
                'type' => 'out',
                'amount' => 510000
            ],
        ];

        foreach ($rows as $row) {
            KasTransaction::firstOrCreate(
                [
                    'date' => $row['date'],
                    'description' => $row['description']
                ],
                $row
            );
        }
    }
}
