<?php

namespace Database\Seeders;

use App\Models\ProgramKerja;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // PERINGATAN:
        // Menghapus seluruh data program kerja yang sudah ada.
        // Gunakan hanya jika data lama memang ingin diganti.
        ProgramKerja::query()->delete();

        $departments = [
            'Keilmuan Pengajar' => [
                'prefix' => 'KP',
                'programs' => [
                    'DSI Informatics Expo 2026',
                    'Workshop Teknologi Informasi',
                    'Seminar Nasional Artificial Intelligence',
                    'Pelatihan Web Development',
                    'UI/UX Design Competition',
                    'Data Science Bootcamp',
                    'Sharing Session Teknologi',
                    'Pelatihan Cyber Security',
                    'Tech Innovation Challenge',
                    'Study Club Pemrograman',
                    'Olimpiade Teknologi Informasi',
                    'Kelas Persiapan Kompetisi Nasional',
                ],
            ],

            'PSDM' => [
                'prefix' => 'PS',
                'programs' => [
                    'LKMM-TD DSI 2026',
                    'Inaugurasi dan Welcoming Party',
                    'Upgrading Pengurus KBMDSI',
                    'Bonding Internal Pengurus',
                    'Leadership Training',
                    'Staff Development Program',
                    'Evaluasi Kinerja Pengurus',
                    'Pelatihan Public Speaking',
                    'Mentoring Anggota Baru',
                    'Makrab KBMDSI',
                    'Sharing Session Alumni',
                    'Apresiasi Pengurus Terbaik',
                ],
            ],

            'KWU' => [
                'prefix' => 'KW',
                'programs' => [
                    'DSI Entrepreneurship Day',
                    'Workshop Digital Marketing',
                    'Business Plan Competition',
                    'Bazar Kewirausahaan Mahasiswa',
                    'Pelatihan Manajemen Keuangan',
                    'Seminar Startup Digital',
                    'Kelas Branding Produk',
                    'Business Talk bersama Alumni',
                    'Creative Product Market',
                    'Pelatihan Bisnis Online',
                    'Entrepreneurship Bootcamp',
                    'Pameran Produk Mahasiswa',
                ],
            ],

            'Medkominfo' => [
                'prefix' => 'MK',
                'programs' => [
                    'Bina Desa Digital',
                    'Studi Banding Eksternal 2026',
                    'Pengelolaan Media Sosial KBMDSI',
                    'Pelatihan Desain Grafis',
                    'Dokumentasi Kegiatan Kabinet',
                    'Pembuatan Majalah Digital',
                    'Workshop Fotografi dan Videografi',
                    'Pengembangan Website KBMDSI',
                    'Podcast Teknologi Informasi',
                    'Campaign Digital KBMDSI',
                    'Pelatihan Content Creator',
                    'Publikasi dan Branding Organisasi',
                ],
            ],

            'Sosial Profesi' => [
                'prefix' => 'SP',
                'programs' => [
                    'Pengabdian Masyarakat Desa Binaan',
                    'Aksi Sosial dan Donasi',
                    'Bakti Sosial Mahasiswa',
                    'Gerakan Peduli Lingkungan',
                    'Donor Darah KBMDSI',
                    'Kunjungan Panti Asuhan',
                    'Edukasi Literasi Digital',
                    'Relawan Teknologi Masyarakat',
                    'Kampanye Peduli Pendidikan',
                    'Program Berbagi Ramadan',
                    'Pelatihan Digital untuk Masyarakat',
                    'Social Impact Project',
                ],
            ],
        ];

        $pics = [
            'Alya Putri',
            'Fahri Dewantoro',
            'Nadya Maharani',
            'Herda Ariesta',
            'Rizky Ananda',
            'Nabila Zahra',
            'Dimas Prakoso',
            'Citra Lestari',
            'Baskara Arya',
            'Jason Pratama',
            'Raka Gandesta',
            'Sthephany SheenMoulia',
        ];

        $places = [
            'FILKOM UB',
            'Gedung G FILKOM UB',
            'Ruang Meeting FILKOM',
            'Universitas Brawijaya',
            'Malang',
            'Samantha Krida UB',
            'Aula FILKOM UB',
            'Kota Malang',
            'Kusuma Agrowisata',
            'Surabaya',
            'Kabupaten Malang',
            'Portal DSI Online',
        ];

        $stages = [
            'Persiapan Materi',
            'Open Recruitment',
            'Survei Lapangan',
            'Finalisasi Konsep',
            'Koordinasi Mitra',
            'Penyusunan Proposal',
            'Persiapan Acara',
            'Pelaksanaan Kegiatan',
            'Evaluasi Kegiatan',
            'Analisis Data',
            'Publikasi',
            'Finalisasi Laporan',
        ];

        $statuses = [
            'Belum Terbit',
            'Draft H-2 Acara',
            'Tahap Proposal',
            'Review Proposal',
            'Review DPA',
            'Disahkan DPA (Paripurna)',
        ];

        $progressValues = [
            10, 20, 30, 40, 50, 60,
            65, 70, 75, 85, 90, 100,
        ];

        foreach ($departments as $division => $data) {
            foreach ($data['programs'] as $index => $programName) {
                $number = $index + 1;

                $startMonth = (($index + 1) % 12) + 1;
                $startDay = 5 + ($index * 2);

                $startDate = sprintf(
                    '2026-%02d-%02d',
                    $startMonth,
                    $startDay
                );

                $endDate = date(
                    'Y-m-d',
                    strtotime($startDate . ' +2 days')
                );

                $code = sprintf(
                    '%s-%02d',
                    $data['prefix'],
                    $number
                );

                ProgramKerja::create([
                    'kode' => $code,
                    'nama' => $programName,
                    'divisi' => $division,
                    'pic' => $pics[$index],
                    'tanggal_mulai' => $startDate,
                    'tanggal_selesai' => $endDate,
                    'tempat' => $places[$index],
                    'pagu' => 2500000 + ($index * 1250000),
                    'progres' => $progressValues[$index],
                    'tahap' => $stages[$index],
                    'status_lpj' => $statuses[$index % count($statuses)],
                ]);
            }
        }
    }
}
