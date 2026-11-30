# Data Flow Diagram (DFD)

Disusun dari kode yang dibuat. Bisa dibuka di editor yang mendukung Mermaid (misalnya https://mermaid.live), lalu diekspor menjadi gambar untuk laporan. Simbol mengikuti Tabel 2.3 di proposal: entitas luar, proses, aliran data, dan penyimpanan data.

## Diagram Konteks (Level 0)

```mermaid
flowchart LR
    P[Pelanggan]
    A[Admin]
    S(("0<br/>Sistem Informasi<br/>Reservasi Layanan<br/>Happy Car Wash"))

    P -- "data registrasi, data login,<br/>data reservasi, permintaan batal" --> S
    S -- "info layanan dan harga,<br/>jam tersedia, status reservasi" --> P

    A -- "data login, data layanan,<br/>perubahan status, pencatatan bayar,<br/>filter laporan" --> S
    S -- "data reservasi, data pelanggan,<br/>transaksi, laporan pendapatan" --> A
```

## DFD Level 1

```mermaid
flowchart LR
    P[Pelanggan]
    A[Admin]

    P1(("1.0<br/>Registrasi<br/>dan Login"))
    P2(("2.0<br/>Kelola<br/>Layanan"))
    P3(("3.0<br/>Reservasi<br/>Online"))
    P4(("4.0<br/>Kelola<br/>Reservasi"))
    P5(("5.0<br/>Pembayaran"))
    P6(("6.0<br/>Laporan"))

    D1[("D1 Pengguna")]
    D2[("D2 Layanan")]
    D3[("D3 Reservasi")]
    D4[("D4 Transaksi")]

    P -- "data registrasi, login" --> P1
    A -- "data login" --> P1
    P1 <--> D1
    P1 -- "hak akses" --> P
    P1 -- "hak akses" --> A

    A -- "tambah, ubah, hapus layanan" --> P2
    P2 <--> D2

    D2 -- "daftar layanan" --> P3
    D3 -- "jam terisi" --> P3
    P -- "pilih layanan, tanggal, jam, plat" --> P3
    P3 -- "reservasi baru, pembatalan" --> D3
    P3 -- "jam tersedia, kode reservasi, status" --> P

    D3 -- "data reservasi" --> P4
    D1 -- "data pelanggan" --> P4
    A -- "konfirmasi, mulai, selesai, batal" --> P4
    P4 -- "status baru" --> D3
    P4 -- "daftar reservasi, data pelanggan" --> A

    D3 -- "reservasi selesai" --> P5
    A -- "terima pembayaran" --> P5
    P5 -- "transaksi, status lunas" --> D4
    P5 -- "status lunas" --> D3

    D4 -- "data transaksi" --> P6
    D3 -- "data layanan terjual" --> P6
    A -- "jenis laporan, tanggal, bulan atau periode" --> P6
    P6 -- "laporan harian, bulanan, periode" --> A
```

## Keterangan proses

| Proses | Isi | Kode |
|--------|-----|------|
| 1.0 Registrasi dan Login | Pelanggan mendaftar, pengguna masuk dengan email dan kata sandi, hak akses menurut peran | `AuthController`, `AdminOnly` |
| 2.0 Kelola Layanan | Admin menambah, mengubah, menonaktifkan, menghapus layanan | `Admin\LayananController` |
| 3.0 Reservasi Online | Pelanggan memilih layanan dan jam yang tersedia, sistem mencegah bentrok jadwal | `Pelanggan\ReservasiController`, `JadwalService` |
| 4.0 Kelola Reservasi | Admin memantau reservasi dan mengubah status | `Admin\ReservasiController` |
| 5.0 Pembayaran | Admin mencatat pembayaran tunai di lokasi setelah layanan selesai | `Reservasi::bayar()` |
| 6.0 Laporan | Rekap pendapatan harian, bulanan, atau periode tertentu | `Admin\LaporanController` |

Catatan: penamaan dan penomoran proses di atas adalah usulan. Sesuaikan dengan format DFD yang diminta pembimbing atau kampus.
