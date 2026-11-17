# Latihan Laravel: Catatan Pribadi

Proyek latihan untuk belajar Laravel dari dasar. Aplikasi ini memungkinkan
pengguna mendaftar, login, lalu menulis dan melihat catatan miliknya sendiri.
Dibuat sebagai persiapan sebelum membangun proyek web tes minat bakat.

## Fitur

- Registrasi dan login (Laravel Breeze)
- Tambah catatan dengan validasi form
- Setiap pengguna hanya bisa melihat catatannya sendiri
- Halaman detail catatan dengan pengecekan kepemilikan

## Teknologi

Laravel 13, PHP 8.3, MySQL, Blade, Tailwind (bawaan Breeze), Vite

## Cara menjalankan

1. Clone repo ini.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`, lalu jalankan `php artisan key:generate`.
4. Buat database kosong di MySQL, lalu isi `DB_DATABASE`, `DB_USERNAME`, dan
   `DB_PASSWORD` di file `.env`.
5. Jalankan `php artisan migrate`.
6. Jalankan `npm install`, lalu `npm run dev` (biarkan tetap berjalan).
7. Buka aplikasi lewat alamat lokal dari Laragon.

## Yang saya pelajari

Singkat saja: routing dan controller, Blade, migration dan Eloquent,
validasi, autentikasi, relasi antar tabel, dan pentingnya mengecek
kepemilikan data (bukan cuma status login).