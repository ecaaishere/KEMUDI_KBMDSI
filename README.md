
# KEMUDI — Sistem Informasi Keuangan dan Administrasi KBMDSI IMAGINERA

Aplikasi berbasis Laravel untuk mendukung pengelolaan keuangan, transaksi kas, serta pengajuan dan verifikasi dokumen LPJ/LAK KBMDSI IMAGINERA.

## Teknologi

- PHP 8.3+
- Laravel 13
- Blade
- MySQL / MariaDB atau SQLite (sesuai konfigurasi proyek)
- Tailwind CSS 4
- Vite
- Node.js 20+ dan npm

## Fitur

### 1. Kas & Keuangan
- Ringkasan pemasukan, pengeluaran, dan saldo otomatis.
- Filter transaksi berdasarkan jenis, periode, dan pencarian.
- Tambah, edit, dan hapus transaksi.
- Grafik arus kas mingguan.
- Penyimpanan transaksi ke database.
- Layout responsif untuk desktop dan mobile.

### 2. Pengajuan & Verifikasi LPJ/LAK
- Pengajuan dokumen LPJ/LAK.
- Validasi formulir dan unggah dokumen PDF.
- Ringkasan statistik pengajuan.
- Riwayat pengajuan dan status verifikasi.
- Pencarian program kerja dan filter status.
- Unggah ulang dokumen ketika status revisi.
- Pratinjau dan unduh berkas.
- Penghapusan pengajuan sesuai ketentuan status.

## Menjalankan Proyek Secara Lokal

### 1. Persiapan

Pastikan PHP, Composer, Node.js, dan npm sudah terpasang.

Clone repository:

```bash
git clone <URL-REPOSITORY>
cd <NAMA-FOLDER-PROYEK>
```

### 2. Instalasi dependency

```bash
composer install
npm install
```

### 3. Konfigurasi environment

Salin `.env.example` menjadi `.env`.

Windows:

```bash
copy .env.example .env
```

macOS/Linux:

```bash
cp .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

Sesuaikan konfigurasi database pada file `.env` dengan database yang digunakan tim.

### 4. Migrasi database

```bash
php artisan migrate --seed
```

Pastikan database sudah dibuat dan konfigurasi koneksinya benar sebelum menjalankan migrasi.

### 5. Menjalankan aplikasi

Jalankan server Laravel:

```bash
php artisan serve
```

Jalankan Vite pada terminal terpisah:

```bash
npm run dev
```

Buka aplikasi melalui:

http://127.0.0.1:8000

Untuk build asset produksi:

```bash
npm run build
```

## Seeder

Data contoh disediakan melalui seeder proyek, termasuk data transaksi kas dan pengajuan LPJ/LAK.

Untuk menjalankan ulang seluruh migrasi beserta data contoh:

```bash
php artisan migrate:fresh --seed
```

**Perhatian:** Perintah tersebut menghapus seluruh tabel dan data yang ada sebelum membuat ulang database. Jangan jalankan pada database produksi yang berisi data asli.

## Catatan

- Sesuaikan konfigurasi database dengan `.env.example` dan kesepakatan tim.
- Jangan commit file `.env`, `vendor/`, `node_modules/`, atau kredensial database ke repository.
- Pastikan seluruh fitur dan seeder telah diuji setelah penggabungan branch.
