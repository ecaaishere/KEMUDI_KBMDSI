<?php

namespace Database\Seeders;

use App\Models\ProgramKerja;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['KL-01','DSI Informatics Expo 2026','PIT','Fahri Dewantoro','2026-05-18','2026-05-20','Gedung G FILKOM UB',18500000,95,'Finalisasi Booth','Draft H-2 Acara'],
            ['PS-02','LKMM-TD DSI 2026','PSDM','Nadya Maharani','2026-06-06','2026-06-07','Kusuma Agrowisata',12000000,40,'Open Recruitment','Belum Terbit'],
            ['PM-01','Bina Desa Digital: SIM BumDes','MEDKOMINFO','Sthephany SheenMoulia','2026-07-15','2026-07-28','Ds. Poncokusumo Malang',14200000,60,'Survei Lapangan','Tahap Proposal'],
            ['HM-02','Studi Banding Eksternal 2026','MEDKOMINFO','Herda Ariesta','2026-03-12','2026-03-14','Surabaya & Depok',8900000,100,'Selesai Total','Disahkan DPA (Paripurna)'],
            ['LB-01','Survey Evaluasi Tengah Semester','ADVOKESMA','Raka Gandesta','2026-05-01','2026-05-15','Portal DSI Online',2450000,90,'Analisis Data','Review DPA'],
            ['PS-01','Inaugurasi & Welcoming Party 2026','PSDM','Baskara Arya','2026-08-22','2026-08-22','Samantha Krida UB',11700000,25,'Persetujuan Dekan','Review Proposal'],
            ['KL-02','Workshop Teknologi Informasi','Keilmuan','Alya Putri','2026-09-10','2026-09-11','FILKOM UB',6500000,20,'Persiapan Materi','Belum Terbit'],
            ['PG-01','Pengabdian Masyarakat Desa Binaan','Pengmas','Dimas Prakoso','2026-09-18','2026-09-20','Kabupaten Malang',9800000,15,'Koordinasi Mitra','Tahap Proposal'],
            ['LB-02','Riset dan Inovasi Mahasiswa','Litbang','Nabila Zahra','2026-10-02','2026-10-03','FILKOM UB',4200000,10,'Penyusunan Riset','Belum Terbit'],
            ['HM-01','Company Visit 2026','Humas','Rizky Ananda','2026-10-15','2026-10-16','Kota Surabaya',7500000,5,'Persiapan','Belum Terbit'],
            ['KS-01','Rapat Kerja Kabinet','Kestari / BPH','Jason Pratama','2026-02-10','2026-02-11','Ruang Meeting FILKOM',3500000,100,'Selesai Total','Disahkan DPA (Paripurna)'],
            ['PG-02','Aksi Sosial dan Donasi','Pengmas','Citra Lestari','2026-11-05','2026-11-06','Kota Malang',5100000,0,'Perencanaan','Belum Terbit'],
        ];

        foreach ($rows as $r) {
            ProgramKerja::updateOrCreate(['kode' => $r[0]], [
                'nama'=>$r[1], 'divisi'=>$r[2], 'pic'=>$r[3], 'tanggal_mulai'=>$r[4],
                'tanggal_selesai'=>$r[5], 'tempat'=>$r[6], 'pagu'=>$r[7], 'progres'=>$r[8],
                'tahap'=>$r[9], 'status_lpj'=>$r[10],
            ]);
        }
    }
}
