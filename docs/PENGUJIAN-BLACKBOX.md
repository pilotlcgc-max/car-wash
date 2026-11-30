# Rancangan Pengujian Black Box

Isi kolom "Hasil sebenarnya" dan "Status" saat Anda menjalankan pengujian di aplikasi. Contoh data: akun admin `admin@happycarwash.test` (kata sandi `admin123`) dan pelanggan `pelanggan1@contoh.test` (kata sandi `password`) dari seeder.

| No | Fungsi | Skenario | Masukan | Hasil yang diharapkan | Hasil sebenarnya | Status |
|----|--------|----------|---------|-----------------------|------------------|--------|
| 1 | Registrasi | Data valid | Nama, email baru, HP, kata sandi 6+ karakter | Akun dibuat, langsung login, diarahkan ke halaman reservasi | | |
| 2 | Registrasi | Email sudah dipakai | Email yang sudah terdaftar | Muncul pesan "Email sudah terdaftar" | | |
| 3 | Registrasi | Konfirmasi kata sandi beda | Dua kata sandi berbeda | Muncul pesan konfirmasi tidak cocok | | |
| 4 | Login | Kredensial benar (pelanggan) | Email dan kata sandi benar | Masuk dan diarahkan ke halaman reservasi | | |
| 5 | Login | Kredensial benar (admin) | Akun admin | Masuk dan diarahkan ke dashboard admin | | |
| 6 | Login | Kata sandi salah | Kata sandi keliru | Muncul pesan "Email atau kata sandi salah" | | |
| 7 | Akses | Pelanggan membuka `/admin` | Login pelanggan, buka `/admin` | Ditolak (403) | | |
| 8 | Akses | Tamu membuka `/reservasi/baru` | Belum login | Diarahkan ke halaman masuk | | |
| 9 | Daftar layanan | Pelanggan melihat layanan | Buka beranda | Layanan aktif tampil dengan harga dan durasi | | |
| 10 | Reservasi | Data valid | Layanan, tanggal, jam kosong, plat nomor | Reservasi tersimpan, status Menunggu, kode HCW-xxxxx tampil | | |
| 11 | Reservasi | Jam penuh | Pilih jam yang sudah terisi kapasitas penuh | Jam tidak bisa dipilih (tombol nonaktif, tertulis "Penuh") | | |
| 12 | Reservasi | Layanan lebih dari 1 jam | Layanan 120 menit pada jam yang jam berikutnya penuh | Jam tidak tersedia | | |
| 13 | Reservasi | Melewati jam tutup | Layanan 2 jam dimulai satu jam sebelum tutup | Jam tidak tersedia ("Melewati jam tutup") | | |
| 14 | Reservasi | Jam sudah lewat | Tanggal hari ini, jam yang sudah lewat | Jam tidak bisa dipilih | | |
| 15 | Reservasi | Plat nomor kosong | Kosongkan plat nomor | Muncul pesan "Plat nomor wajib diisi" | | |
| 16 | Status reservasi | Pelanggan melihat status | Buka Status Reservasi | Hanya reservasi milik sendiri tampil | | |
| 17 | Pembatalan | Pelanggan batalkan | Reservasi Menunggu, klik Batalkan | Status Dibatalkan, jam kembali tersedia | | |
| 18 | Pembatalan | Sudah dikerjakan | Reservasi berstatus Dikerjakan | Tombol Batalkan tidak muncul | | |
| 19 | Kelola reservasi | Ubah status | Klik Konfirmasi, Mulai cuci, Selesaikan | Status berubah berurutan | | |
| 20 | Pembayaran | Terima bayar | Reservasi Selesai, klik Terima bayar | Transaksi TRX-xxxxx dibuat, status Lunas | | |
| 21 | Pembayaran | Belum selesai | Reservasi belum Selesai | Tombol Terima bayar tidak muncul | | |
| 22 | Kelola layanan | Tambah | Nama, jenis, harga, durasi | Layanan baru tampil di daftar dan di sisi pelanggan | | |
| 23 | Kelola layanan | Ubah harga | Ubah harga layanan | Harga baru tampil, reservasi lama tidak berubah | | |
| 24 | Kelola layanan | Hapus yang punya riwayat | Hapus layanan yang pernah dipesan | Ditolak dengan pesan, disarankan menonaktifkan | | |
| 25 | Data pelanggan | Lihat | Buka menu Pelanggan | Daftar pelanggan dengan jumlah reservasi dan total belanja | | |
| 26 | Laporan | Harian | Pilih tanggal yang punya transaksi | Total, jumlah transaksi, dan rincian sesuai | | |
| 27 | Laporan | Bulanan | Pilih bulan | Total, grafik per hari, dan rekap per layanan sesuai | | |
| 28 | Laporan | Cetak | Klik Versi cetak lalu Cetak | Halaman cetak terbuka dan dialog cetak muncul | | |

## Pengujian otomatis (opsional)

`php artisan test` menjalankan `tests/Feature/ReservasiTest.php`, yang mencakup kasus 7, 8, 11, 12, 13, 17, 20 pada tabel di atas.

## SUS

Kuesioner 10 pernyataan dan rumus skor sudah ada di Bab II proposal Anda. Setelah sistem selesai, bagikan ke responden (admin dan pelanggan), lalu hitung: skor ganjil dikurangi 1, skor genap 5 dikurangi jawaban, jumlahkan, kalikan 2,5.
