<?php

namespace App\Services;

use App\Exceptions\SlotPenuhException;
use App\Models\Layanan;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Pengelolaan jadwal reservasi dan pencegahan bentrok.
 *
 * Aturan: setiap jam hanya bisa melayani sejumlah `kapasitas` kendaraan. Layanan yang
 * berdurasi lebih dari 60 menit menempati beberapa jam berurutan. Reservasi dibatalkan
 * tidak dihitung, sehingga jamnya kembali tersedia.
 */
class JadwalService
{
    public function buka(): int
    {
        return (int) config('carwash.jam_buka');
    }

    public function tutup(): int
    {
        return (int) config('carwash.jam_tutup');
    }

    public function kapasitas(): int
    {
        return (int) config('carwash.kapasitas');
    }

    /** Jumlah kendaraan per jam pada suatu tanggal: [jam => jumlah]. */
    public function beban(string $tanggal, bool $kunci = false): array
    {
        $query = Reservasi::where('tanggal', $tanggal)->where('status', '!=', 'dibatalkan');
        if ($kunci) {
            $query->lockForUpdate();
        }

        $beban = [];
        foreach ($query->get(['id', 'jam_mulai', 'jumlah_jam']) as $r) {
            for ($h = $r->jam_mulai; $h < $r->jam_mulai + $r->jumlah_jam; $h++) {
                $beban[$h] = ($beban[$h] ?? 0) + 1;
            }
        }

        return $beban;
    }

    /** Sisa kapasitas bila layanan berdurasi $blok jam dimulai pada $jam. 0 berarti tidak bisa. */
    public function sisa(string $tanggal, int $jam, int $blok, array $beban): int
    {
        return $this->alasan($tanggal, $jam, $blok, $beban)[0];
    }

    /** @return array{0:int,1:?string} [sisa, alasan jika tidak tersedia] */
    public function alasan(string $tanggal, int $jam, int $blok, array $beban): array
    {
        if ($tanggal < now()->toDateString()) {
            return [0, 'Tanggal sudah lewat'];
        }
        if ($jam < $this->buka() || $jam + $blok > $this->tutup()) {
            return [0, 'Melewati jam tutup'];
        }
        if ($tanggal === now()->toDateString() && $jam <= now()->hour) {
            return [0, 'Sudah lewat'];
        }

        $sisa = $this->kapasitas();
        for ($i = 0; $i < $blok; $i++) {
            $sisa = min($sisa, $this->kapasitas() - ($beban[$jam + $i] ?? 0));
        }

        return $sisa > 0 ? [$sisa, null] : [0, 'Penuh'];
    }

    /** Daftar jam untuk tanggal dan layanan tertentu, dipakai halaman reservasi. */
    public function daftarSlot(string $tanggal, Layanan $layanan): array
    {
        $beban = $this->beban($tanggal);
        $blok = $layanan->blok();
        $slot = [];

        for ($h = $this->buka(); $h < $this->tutup(); $h++) {
            [$sisa, $alasan] = $this->alasan($tanggal, $h, $blok, $beban);
            $slot[] = [
                'jam' => $h,
                'label' => sprintf('%02d:00', $h),
                'tersedia' => $sisa > 0,
                'sisa' => $sisa,
                'alasan' => $alasan,
            ];
        }

        return $slot;
    }

    /**
     * Buat reservasi baru. Pengecekan dan penyimpanan dilakukan dalam satu transaksi
     * database dengan penguncian baris, agar dua pelanggan tidak bisa mengambil jam
     * terakhir secara bersamaan.
     *
     * @throws SlotPenuhException
     */
    public function buat(User $user, Layanan $layanan, array $data): Reservasi
    {
        return DB::transaction(function () use ($user, $layanan, $data) {
            $beban = $this->beban($data['tanggal'], true);
            [$sisa, $alasan] = $this->alasan($data['tanggal'], (int) $data['jam_mulai'], $layanan->blok(), $beban);

            if ($sisa < 1) {
                throw new SlotPenuhException("Jam yang dipilih tidak tersedia ({$alasan}). Silakan pilih jam lain.");
            }

            return $this->simpan($user, $layanan, $data);
        });
    }

    /** Simpan tanpa pengecekan jadwal. Dipakai internal dan oleh seeder data contoh. */
    public function simpan(User $user, Layanan $layanan, array $data): Reservasi
    {
        $r = Reservasi::create([
            'user_id' => $user->id,
            'layanan_id' => $layanan->id,
            'nama_pelanggan' => $data['nama_pelanggan'],
            'no_hp' => $data['no_hp'],
            'plat_nomor' => strtoupper($data['plat_nomor']),
            'layanan_nama' => $layanan->nama,
            'harga' => $layanan->harga,
            'durasi_menit' => $layanan->durasi_menit,
            'tanggal' => $data['tanggal'],
            'jam_mulai' => (int) $data['jam_mulai'],
            'jumlah_jam' => $layanan->blok(),
            'status' => $data['status'] ?? 'menunggu',
            'lunas' => false,
            'catatan' => $data['catatan'] ?? null,
        ]);

        $r->kode = 'HCW-' . str_pad((string) $r->id, 5, '0', STR_PAD_LEFT);
        $r->save();

        return $r;
    }
}
