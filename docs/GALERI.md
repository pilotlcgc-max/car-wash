# Galeri Foto di Halaman Awal (Revisi 2)

Galeri tampil di bagian bawah halaman awal, setelah Daftar layanan. Foto bisa diklik untuk diperbesar, dan bisa digeser dengan tombol panah atau tombol kiri dan kanan di keyboard.

## Menambah foto
1. Siapkan foto (format `jpg`, `jpeg`, `png`, `webp`, atau `gif`).
2. Taruh di folder **`public/images/galeri`** pada proyek.
3. Muat ulang halaman awal. Tidak perlu `migrate` atau perintah lain.

Aturan yang berlaku:
- **Nama file menjadi keterangan foto.** `cuci-mobil-premium.jpg` tampil sebagai "Cuci mobil premium". Pakai tanda hubung atau garis bawah sebagai pemisah kata.
- **Urutan** mengikuti nama file. Beri awalan angka bila ingin mengatur urutan: `01-depan.jpg`, `02-ruang-tunggu.jpg`.
- Maksimal **24 foto** yang ditampilkan.
- Enam file `contoh-1.svg` sampai `contoh-6.svg` hanyalah foto contoh. Begitu ada satu foto asli di folder itu, foto contoh otomatis tidak tampil. Anda boleh menghapusnya.

## Ukuran foto yang disarankan
- Lebar sekitar 1200 piksel, rasio 4:3 (landscape) paling rapi, karena kotak galeri dipotong ke rasio 4:3.
- Ukuran file di bawah 300 KB per foto supaya halaman cepat dibuka. Foto dari kamera HP biasanya 3 sampai 6 MB, jadi perkecil dulu (misalnya lewat squoosh.app atau fitur Resize di Paint).

## Di hosting (Hostinger lewat GitHub)
Tambahkan foto ke repositori GitHub pada folder `public/images/galeri`, lalu jalankan Deploy ulang. Atau, bila Anda punya akses File Manager, unggah langsung ke folder `public/images/galeri` di server (pada folder proyek, bukan di luar `public`).

## Catatan
- Foto disimpan sebagai file biasa di folder proyek, bukan di database, jadi tidak ada menu admin untuk mengunggah foto. Kalau nanti diperlukan unggah foto lewat menu admin, itu bisa ditambahkan sebagai pengembangan.
- Gunakan foto yang Anda miliki atau yang sudah mendapat izin pemakaian.
