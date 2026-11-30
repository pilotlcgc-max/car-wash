# Happy Car Wash: Sistem Informasi Reservasi Layanan (Laravel + MySQL)

Kode ini adalah **lapisan aplikasi** yang ditempelkan di atas proyek Laravel baru. Folder `vendor` tidak disertakan, jadi Anda membuat proyek Laravel dulu lewat Composer, lalu menyalin isi folder ini ke dalamnya.

## Kebutuhan
- Windows dengan XAMPP (Apache dan MySQL aktif), PHP 8.2 atau lebih baru
- Composer (https://getcomposer.org)

## Langkah pemasangan (PowerShell atau CMD)

1. Jalankan Apache dan MySQL di XAMPP. Buka phpMyAdmin (`http://localhost/phpmyadmin`), buat database kosong bernama `happy_car_wash` dengan collation `utf8mb4_unicode_ci`.
2. Buat proyek Laravel:
   ```
   composer create-project laravel/laravel happy-car-wash
   ```
3. Salin **seluruh isi** folder ini (`app`, `config`, `database`, `docs`, `public`, `resources`, `routes`, `tests`, `.env.example`) ke dalam folder `happy-car-wash`. Pilih **Replace** bila diminta menimpa file yang sama (`routes/web.php`, `app/Models/User.php`, `app/Providers/AppServiceProvider.php`, `.env.example`).
4. Di dalam folder `happy-car-wash`, siapkan `.env`:
   ```
   del .env
   copy .env.example .env
   php artisan key:generate
   ```
   Bila MySQL XAMPP Anda memakai kata sandi, isi `DB_PASSWORD` di `.env`.
5. Buat tabel dan isi data contoh:
   ```
   php artisan migrate --seed
   ```
6. Jalankan:
   ```
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`.

## Akun contoh
| Peran | Email | Kata sandi |
|-------|-------|------------|
| Admin | admin@happycarwash.test | admin123 |
| Pelanggan | pelanggan1@contoh.test | password |

Ganti kata sandi admin sebelum dipakai di luar pengujian.

## Mengubah data usaha
- Jam buka, jam tutup, kapasitas per jam, dan batas hari reservasi: `config/carwash.php`.
- Layanan dan harga: lewat menu **Layanan** di akun admin. Daftar awal di `database/seeders/DatabaseSeeder.php` adalah **contoh**, ganti dengan data asli Happy Car Wash.
- Setelah mengubah seeder, ulangi dengan `php artisan migrate:fresh --seed` (menghapus semua data).

## Pengujian
```
php artisan test
```
Tes otomatis memakai SQLite di memori (bawaan Laravel), jadi tidak menyentuh database MySQL Anda. Pastikan ekstensi `pdo_sqlite` aktif di `php.ini` XAMPP (biasanya sudah).

## Dokumen pendukung
- `docs/PEMETAAN-PENELITIAN.md`: kecocokan fitur dengan ruang lingkup dan kebutuhan di proposal
- `docs/STRUKTUR-DATABASE.md`: ERD dan struktur tabel
- `docs/PENGUJIAN-BLACKBOX.md`: 28 kasus uji siap diisi untuk Bab IV

## Catatan penting
Kode ini ditulis dan diperiksa sintaksnya (`php -l`) tetapi **belum dijalankan di lingkungan lengkap Laravel**, karena akses ke Packagist tidak tersedia saat penyusunan. Jalankan `php artisan test` dan telusuri alurnya sekali di browser. Bila ada galat, kirimkan pesan galatnya apa adanya.
