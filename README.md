# Latihan Laravel: Catatan dengan Tinjauan Konselor

Proyek latihan untuk belajar Laravel dari dasar. Pengguna bisa mendaftar,
login, lalu menulis catatan. Ada dua peran: **siswa** dan **konselor**.
Konselor bisa melihat semua kiriman siswa dan menulis tanggapan, tapi
tanggapan baru muncul di sisi siswa setelah konselor menyetujuinya.

Proyek ini sengaja dibuat sebagai persiapan untuk membangun aplikasi tes
minat bakat berbasis AI, yang alurnya mirip: hasil ditinjau manusia dulu
sebelum sampai ke pengguna.

## Fitur

- Registrasi dan login (Laravel Breeze)
- Peran pengguna: siswa dan konselor
- Siswa bisa menambah catatan (dengan validasi) dan melihat detailnya
- Siswa hanya bisa melihat catatannya sendiri
- Halaman konselor untuk melihat semua kiriman siswa dan menulis tanggapan
- Status tanggapan: `menunggu` atau `disetujui`
- Tanggapan hanya tampil ke siswa setelah disetujui konselor
- Kalau tanggapan diubah lagi, statusnya kembali ke `menunggu`

## Teknologi

Laravel 13, PHP 8.3, MySQL, Blade, Tailwind dan Alpine (bawaan Breeze), Vite

## Cara menjalankan

1. Clone repo ini
2. Jalankan `composer install`
3. Salin `.env.example` menjadi `.env`, lalu jalankan `php artisan key:generate`
4. Buat database kosong di MySQL, lalu isi `DB_DATABASE`, `DB_USERNAME`,
   dan `DB_PASSWORD` di file `.env`
5. Jalankan `php artisan migrate`
6. Jalankan `npm install`, lalu `npm run dev` (biarkan tetap berjalan)
7. Buka aplikasi lewat alamat lokal, misalnya dari Laragon

## Membuat akun konselor

Akun yang mendaftar lewat form selalu berperan `siswa`. Peran konselor
sengaja tidak bisa dipilih lewat form pendaftaran. Cara membuatnya:

1. Daftar akun biasa lewat halaman register
2. Jalankan `php artisan tinker`, lalu:

```php
$u = App\Models\User::where('email', 'email-akunmu')->first();
$u->peran = 'konselor';
$u->save();
```

## Keputusan desain

- **Peran tidak diterima dari form.** Peran dan `user_id` diambil dari
  sesi login atau diatur lewat kode, supaya tidak bisa dipalsukan dari browser.
- **Tanggapan yang diubah kembali ke `menunggu`.** Supaya yang dilihat
  siswa selalu versi yang benar-benar sudah disetujui.
- **Halaman konselor dipisah dari halaman siswa.** Akses konselor dijaga
  middleware peran, dan logika kepemilikan di sisi siswa tidak diberi pengecualian.
- **Tanggapan yang belum disetujui tidak dikirim ke browser.** Tampilan
  dirender di server, jadi teksnya tidak ikut terkirim, bukan sekadar disembunyikan.

## Yang saya pelajari

Routing dan controller, Blade, migration dan Eloquent, validasi form,
autentikasi, relasi antar tabel, middleware, serta bedanya autentikasi
(siapa kamu) dengan otorisasi (kamu boleh akses apa).

## Yang belum ada

- Hapus dan edit catatan oleh siswa
- Seeder untuk akun uji
- Pengujian otomatis