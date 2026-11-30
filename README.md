# KEMUDI — Manajemen Program Kerja

Dashboard Laravel untuk pengelolaan program kerja KBMDSI, mengikuti referensi visual yang diberikan.

## Fitur
- Dashboard ringkasan total proker, proker berjalan, DPA disahkan, dan pagu anggaran.
- Filter divisi, pencarian nama/kode/PIC, filter status LPJ/LAK, dan pengurutan.
- CRUD program kerja (tambah, edit, hapus).
- Layout responsif untuk desktop dan mobile.
- Seeder berisi 12 data contoh sesuai konteks tampilan referensi.

## Persyaratan
- PHP 8.3+
- Composer
- MySQL 8+ (atau sesuaikan konfigurasi `.env` untuk SQLite)
- Laravel 13

## Menjalankan di Windows
1. Ekstrak project, buka foldernya melalui VS Code.
2. Buat database MySQL bernama `kemudi` melalui MySQL Workbench/phpMyAdmin.
3. Install dependency:
   ```bash
   composer install
   ```
4. Salin `.env.example` menjadi `.env`, lalu sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
5. Jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan serve
   ```
6. Buka `http://127.0.0.1:8000`.

## Catatan
Data awal adalah data dummy untuk demonstrasi dan dapat diedit atau dihapus melalui antarmuka. Tombol ekspor pada versi ini menggunakan dialog print browser (pilih Save as PDF); ekspor XLS belum diimplementasikan. Modul navigasi selain Manajemen Proker masih berupa tautan placeholder.

## GitHub
```bash
git add .
git commit -m "Build responsive KEMUDI program management dashboard"
git push origin main
```
