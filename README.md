# KEMUDI — Kas & Keuangan KBMDSI IMAGINERA

Dashboard kas dan keuangan berbasis Laravel 13 + Blade + SQLite. UI mengikuti referensi desain yang diberikan, dengan layout desktop/mobile dan CRUD transaksi yang tersimpan di database.

## Fitur

- Ringkasan pemasukan, pengeluaran, dan saldo otomatis dari transaksi.
- Filter transaksi berdasarkan jenis (semua, masuk, keluar), periode, dan pencarian.
- Tambah, edit, dan hapus transaksi (validasi server-side).
- Grafik arus kas mingguan berdasarkan transaksi pada periode yang dipilih.
- Layout responsif dengan navigasi mobile.
- Seeder berisi data contoh agar dashboard langsung terisi.

## Kebutuhan

- PHP 8.3+ dengan ekstensi `pdo_sqlite` dan `sqlite3`.
- Composer 2.
- Node.js 20+ dan npm (opsional; source frontend juga tersedia di `public/css` dan `public/js`, sehingga Vite tidak wajib untuk menjalankan halaman).

## Menjalankan secara lokal

```bash
composer install
php artisan key:generate
```

Salin `.env.example` menjadi `.env` terlebih dahulu (Windows PowerShell: `Copy-Item .env.example .env`; macOS/Linux: `cp .env.example .env`), lalu jalankan `php artisan key:generate`.

Pastikan `.env` menggunakan SQLite:

```env
DB_CONNECTION=sqlite
```

Buat database SQLite bila belum tersedia, lalu jalankan migrasi dan data contoh:

Buat file database kosong (Windows PowerShell: `New-Item -ItemType File -Path database/database.sqlite -Force`; macOS/Linux: `touch database/database.sqlite`), kemudian jalankan:

```bash
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Frontend (opsional)

File yang dijalankan langsung oleh halaman ada di `public/css/app.css` dan `public/js/app.js`. Source yang dapat dikembangkan ada di `resources/css/app.css` dan `resources/js/app.js`.

Jika ingin menggunakan Vite saat pengembangan:

```bash
npm install
npm run dev
```

Untuk build produksi:

```bash
npm run build
```

## Catatan

- Data contoh dibuat oleh `DatabaseSeeder` dan dapat dimuat ulang dengan `php artisan migrate:fresh --seed` (perintah ini menghapus data database yang ada).
- Halaman QRIS dan iuran pengurus pada referensi saat ini berupa komponen tampilan contoh. CRUD transaksi kas sudah terhubung ke database.
- File `.env`, `vendor`, `node_modules`, dan database lokal tidak perlu di-commit ke GitHub.
