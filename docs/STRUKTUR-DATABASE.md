# Struktur Database (untuk Bab III/IV dan ERD)

```mermaid
erDiagram
    USERS ||--o{ RESERVASI : membuat
    LAYANAN ||--o{ RESERVASI : dipesan
    RESERVASI ||--o| TRANSAKSI : dibayar
    USERS ||--o{ TRANSAKSI : mencatat

    USERS {
        bigint id PK
        string name
        string email UK
        string phone
        string password
        string role "admin | pelanggan"
    }
    LAYANAN {
        bigint id PK
        string nama
        string kategori "motor | mobil"
        int harga
        smallint durasi_menit
        text deskripsi
        boolean aktif
    }
    RESERVASI {
        bigint id PK
        string kode UK
        bigint user_id FK
        bigint layanan_id FK
        string nama_pelanggan
        string no_hp
        string plat_nomor
        string layanan_nama "salinan saat reservasi"
        int harga "salinan saat reservasi"
        smallint durasi_menit
        date tanggal
        tinyint jam_mulai
        tinyint jumlah_jam
        string status
        boolean lunas
        text catatan
    }
    TRANSAKSI {
        bigint id PK
        string kode UK
        bigint reservasi_id FK
        int jumlah
        string metode "tunai"
        datetime dibayar_pada
        bigint dicatat_oleh FK
    }
```

Status reservasi: `menunggu` → `dikonfirmasi` → `dikerjakan` → `selesai`. `dibatalkan` bisa dipilih hanya dari `menunggu` atau `dikonfirmasi`.

Harga, nama layanan, dan durasi disalin ke tabel `reservasi` saat dibuat. Dengan begitu perubahan harga di tabel `layanan` tidak mengubah laporan lama.
