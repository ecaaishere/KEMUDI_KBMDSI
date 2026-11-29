<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


# KEMUDI — Pengajuan & Verifikasi LPJ / LAK

Aplikasi Laravel untuk pengajuan dokumen LPJ/LAK dan pemantauan alur verifikasi berjenjang. Tampilan mengikuti gambar referensi: sidebar, topbar, ringkasan statistik, formulir pengajuan, dan kartu riwayat verifikasi.

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- MySQL / MariaDB (Laragon)
- Tailwind CSS 4 dan Vite

## Menjalankan di Laragon (Windows)

1. Ekstrak folder proyek ke `C:\laragon\www\kemudi`.
2. Jalankan Laragon, lalu Start All.
3. Buat database MySQL bernama **`kemudi`** melalui HeidiSQL, phpMyAdmin, atau DBeaver.
4. Buka terminal pada folder proyek dan jalankan:

   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```

5. Pastikan konfigurasi database di `.env` sesuai Laragon. Default proyek:

   ```env
   APP_NAME=KEMUDI
   APP_URL=http://kemudi.test
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kemudi
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Jalankan migrasi dan data contoh:

   ```bash
   php artisan migrate --seed
   ```

7. Pasang dependency frontend dan build asset:

   ```bash
   npm install
   npm run build
   ```

8. Buka **http://kemudi.test**. Laragon biasanya membuat virtual host `.test` otomatis untuk folder di `www`. Jika belum aktif, klik **Menu > www > kemudi** atau aktifkan Auto Virtual Hosts, kemudian restart Laragon.

## Fitur

- **Create:** mengirim pengajuan LPJ/LAK dengan validasi dan unggah PDF (maks. 25 MB).
- **Read:** ringkasan statistik, daftar riwayat, pencarian program kerja, filter status, dan pagination.
- **Update:** unggah ulang dokumen ketika status pengajuan adalah revisi.
- **Delete:** menghapus pengajuan yang belum disahkan. Pengajuan selesai dilindungi dari penghapusan.
- Pratinjau PDF dan unduh berkas.
- Sidebar mobile dengan tombol menu, overlay, dan tombol Escape.
- Area unggah mendukung klik serta drag-and-drop.

## Data contoh

Seeder `PengajuanSeeder` menyiapkan 18 data contoh (14 selesai, 3 verifikasi, 1 revisi) agar statistik dan kartu riwayat langsung terisi seperti referensi. Untuk mengulang data contoh dari awal:

```bash
php artisan db:seed --class=PengajuanSeeder
```

> Perhatian: seeder tersebut menghapus seluruh data pada tabel `pengajuans` sebelum membuat ulang data contoh. Jangan jalankan ulang pada database produksi yang sudah berisi data asli.

## Catatan

- Profil pengguna dan beberapa menu navigasi masih berupa data tampilan statis karena autentikasi serta modul lain belum termasuk ruang lingkup halaman ini.
- File contoh panduan dan SOP tersedia di `public/docs/`. Ganti dengan dokumen resmi sebelum digunakan secara operasional.
- Jangan commit file `.env`, `vendor/`, `node_modules/`, atau kredensial database ke GitHub.
