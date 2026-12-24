# Pemetaan Kode terhadap Proposal Tugas Akhir (Revisi 1)

Judul: Sistem Informasi Reservasi Layanan pada Happy Car Wash Berbasis Web.
Dasar: file `LAPORAN_TA-...-REV_1-New.pdf`, Bab I Bagian 1.5 (Ruang Lingkup, 10 butir) dan Bab III Bagian 3.4.1 (kebutuhan).

## Ruang lingkup Revisi 1 (Bab 1.5)

| No | Ruang lingkup di proposal | Wujud di kode |
|----|---------------------------|---------------|
| 1 | Pembangunan sistem informasi reservasi layanan pencucian kendaraan berbasis website pada Happy Car Wash | Seluruh aplikasi |
| 2 | Laravel, PHP, MySQL | Proyek Laravel, `.env.example` memakai `DB_CONNECTION=mysql` |
| 3 | Dua pengguna. Admin: kelola layanan, pelanggan, jadwal reservasi, transaksi, laporan. Pelanggan: registrasi, login, lihat layanan, reservasi | Kolom `users.role`, middleware `AdminOnly`, `AuthController`, controller di `Admin\` dan `Pelanggan\` |
| 4 | Pelanggan memilih layanan dan jadwal yang tersedia; pengelolaan jadwal menghindari bentrok | `Pelanggan\ReservasiController@slot` dan `store`, `Services\JadwalService` |
| 5 | Data reservasi mencakup pelanggan, layanan, jadwal, dan status reservasi | Tabel `reservasi` (kolom `status`: menunggu, dikonfirmasi, dikerjakan, selesai, dibatalkan) |
| 6 | Pengelolaan transaksi dan laporan pendapatan **berdasarkan periode tertentu** | Tabel `transaksi`, `Admin\LaporanController` dengan jenis **Harian, Bulanan, dan Periode tertentu** (rentang tanggal bebas) |
| 7 | Pembayaran langsung di lokasi setelah layanan selesai; tanpa payment gateway | `Reservasi::bayar()` hanya untuk status Selesai, metode `tunai`; tidak ada integrasi pembayaran daring |
| 8 | Metode Waterfall | Proses penelitian, bukan kode |
| 9 | Pemodelan DFD dan perancangan basis data | `docs/DFD.md`, `docs/STRUKTUR-DATABASE.md` |
| 10 | Black Box Testing dan SUS | `docs/PENGUJIAN-BLACKBOX.md`, tes otomatis di `tests/Feature` |

## Tambahan Revisi 2

| Permintaan revisi | Wujud di kode |
|-------------------|---------------|
| Galeri berisi foto-foto pada halaman awal web | Bagian **Galeri** di bawah Daftar layanan pada beranda (`HomeController`, `resources/views/home.blade.php`). Foto diambil dari folder `public/images/galeri`, bisa diperbesar. Panduan di `docs/GALERI.md`. |

## Kebutuhan fungsional (Bab 3.4.1, tidak berubah)

| Kebutuhan | Rute | Controller |
|-----------|------|------------|
| Admin mengelola data pelanggan | `GET /admin/pelanggan` | `Admin\PelangganController@index` |
| Admin mengelola data layanan | `/admin/layanan` | `Admin\LayananController` |
| Admin mengelola data reservasi | `GET /admin/reservasi`, ubah status, batalkan | `Admin\ReservasiController` |
| Admin mengelola transaksi pembayaran | `POST /admin/reservasi/{id}/bayar` | `Admin\ReservasiController@bayar` |
| Admin melihat dan mencetak laporan transaksi | `GET /admin/laporan`, `GET /admin/laporan/cetak` | `Admin\LaporanController` |
| Pelanggan melihat daftar layanan beserta harga | `GET /` | `HomeController@index` |
| Pelanggan reservasi online | `POST /reservasi` | `Pelanggan\ReservasiController@store` |
| Pelanggan memilih jadwal sesuai ketersediaan | `GET /reservasi/slot` (JSON) | `Pelanggan\ReservasiController@slot` |
| Pelanggan melihat status reservasi | `GET /reservasi` | `Pelanggan\ReservasiController@index` |

## Kebutuhan nonfungsional (Bab 3.4.1, tidak berubah)

| Kebutuhan | Keterangan |
|-----------|------------|
| Diakses lewat komputer atau laptop dengan internet | Tampilan responsif, berjalan di browser |
| Windows | Panduan pemasangan memakai XAMPP di Windows |
| Laravel, HTML, CSS, JavaScript, PHP | Blade (HTML), `public/css/app.css`, JavaScript di halaman reservasi |
| MySQL dengan phpMyAdmin | Database `happy_car_wash` bisa dibuka lewat phpMyAdmin XAMPP |

## Aturan jadwal (inti penelitian)

- Kapasitas per jam diatur di `config/carwash.php` (`kapasitas`).
- Layanan berdurasi lebih dari 60 menit menempati beberapa jam berurutan.
- Jam yang penuh, sudah lewat, atau membuat layanan melewati jam tutup tidak bisa dipilih.
- Saat disimpan, pengecekan diulang di dalam transaksi database dengan `lockForUpdate()`.
- Reservasi berstatus Dibatalkan tidak dihitung, jadi jamnya tersedia lagi.

## Yang masih perlu Anda rapikan di naskah Revisi 1

Hal berikut terlihat di PDF dan tidak bisa saya ubah lewat kode:

1. **Jadwal masih bertentangan.** Bab 3.1.1 menulis Februari sampai Juli 2026 (6 bulan), Bab IV menulis Juni sampai September 2026 (4 bulan). Tabel 4.1 juga memuat baris "Perbaikan Sistem" yang tidak ada di keterangannya (keterangan melompat dari nomor 4 ke 6).
2. **Judul tidak seragam.** Bab III menyebut "Reservasi dan Manajemen Layanan", Bab IV menyebut "Reservasi dan Penjualan". Halaman persetujuan dan pengesahan menulis "SISTEM INFOMASI" (kurang R).
3. **Sistematika Bab I tidak sama dengan isi.** Bab IV di sistematika berjudul "Hasil dan Pembahasan", tetapi di naskah Bab IV adalah "Jadwal Kerja".
4. **Pemodelan tidak konsisten.** Bab 1.5 butir 9 menyebut DFD dan basis data, Bab II 2.16 menyebut UML, Bab III 3.4.2 menyebut DFD dan ERD. Sebaiknya satu daftar yang sama.
5. **Latar belakang masih menyebut "komisi terapis"** padahal tidak ada di ruang lingkup maupun kebutuhan fungsional.
6. **Nomor sitasi tidak cocok dengan daftar pustaka.** Contoh: [2] dipakai untuk Suharjo et al. padahal di daftar pustaka [2] adalah Sugiharto et al.; [6] dipakai untuk Laravel tetapi di daftar pustaka berisi penelitian carwash.
7. **Rumusan masalah kini hanya tentang reservasi online**, sedangkan ruang lingkup dan kode juga mencakup pencegahan bentrok jadwal, transaksi, dan laporan. Tanyakan ke pembimbing apakah itu memang disengaja.
