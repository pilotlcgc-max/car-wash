<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\Reservasi;
use App\Models\User;
use App\Services\JadwalService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Data awal. Daftar layanan, harga, dan durasi di bawah adalah CONTOH.
 * Ganti dengan data asli Happy Car Wash sebelum dipakai atau didemokan.
 */
class DatabaseSeeder extends Seeder
{
    public function run(JadwalService $jadwal): void
    {
        $admin = User::create([
            'name' => 'Admin Happy Car Wash', 'email' => 'admin@happycarwash.test',
            'phone' => '081200000000', 'password' => Hash::make('admin123'), 'role' => 'admin',
        ]);

        $nama = ['Made Wirawan', 'Kadek Ayu', 'Komang Surya', 'Nyoman Dewi', 'Putu Adi', 'Wayan Sari', 'Ketut Budi', 'Gede Arya'];
        $pelanggan = [];
        foreach ($nama as $i => $n) {
            $pelanggan[] = User::create([
                'name' => $n, 'email' => 'pelanggan' . ($i + 1) . '@contoh.test',
                'phone' => '08123400' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'password' => Hash::make('password'), 'role' => 'pelanggan',
            ]);
        }

        $layanan = collect([
            ['Cuci Motor', 'motor', 20000, 30],
            ['Cuci Motor + Semir Ban', 'motor', 30000, 45],
            ['Cuci Mobil Reguler', 'mobil', 50000, 45],
            ['Cuci Mobil + Vakum Interior', 'mobil', 75000, 60],
            ['Cuci Kolong', 'mobil', 40000, 45],
            ['Poles Interior', 'mobil', 120000, 120],
        ])->map(fn ($l) => Layanan::create([
            'nama' => $l[0], 'kategori' => $l[1], 'harga' => $l[2], 'durasi_menit' => $l[3], 'aktif' => true,
        ]));

        // Riwayat 26 hari ke belakang, sudah selesai dan lunas, supaya laporan tidak kosong.
        mt_srand(7);
        for ($mundur = 26; $mundur >= 1; $mundur--) {
            $tanggal = now()->subDays($mundur)->toDateString();
            for ($k = 0, $n = mt_rand(2, 5); $k < $n; $k++) {
                $l = $layanan[mt_rand(0, $layanan->count() - 1)];
                $blok = $l->blok();
                $jam = $jadwal->buka() + mt_rand(0, $jadwal->tutup() - $jadwal->buka() - $blok);
                $beban = $jadwal->beban($tanggal);
                if ($this->penuh($jadwal, $beban, $jam, $blok)) {
                    continue;
                }
                $u = $pelanggan[mt_rand(0, count($pelanggan) - 1)];
                $r = $jadwal->simpan($u, $l, [
                    'tanggal' => $tanggal, 'jam_mulai' => $jam, 'status' => 'selesai',
                    'nama_pelanggan' => $u->name, 'no_hp' => $u->phone,
                    'plat_nomor' => 'DK ' . mt_rand(1000, 9999) . ' ' . chr(65 + mt_rand(0, 7)) . 'Z',
                ]);
                $r->bayar($admin, now()->parse($tanggal)->setTime($jam + $blok, 0));
            }
        }

        // Beberapa reservasi hari ini dan besok untuk mencoba alur status.
        $contoh = [
            [0, 2, 0, 10, 'dikonfirmasi'], [3, 3, 0, 10, 'menunggu'], [5, 0, 0, 9, 'dikerjakan'],
            [6, 5, 0, 13, 'dikonfirmasi'], [0, 0, 1, 9, 'menunggu'], [2, 3, 1, 11, 'dikonfirmasi'],
        ];
        foreach ($contoh as [$p, $l, $tambahHari, $jam, $status]) {
            $u = $pelanggan[$p];
            $jadwal->simpan($u, $layanan[$l], [
                'tanggal' => now()->addDays($tambahHari)->toDateString(), 'jam_mulai' => $jam, 'status' => $status,
                'nama_pelanggan' => $u->name, 'no_hp' => $u->phone, 'plat_nomor' => 'DK ' . mt_rand(1000, 9999) . ' AZ',
            ]);
        }
    }

    private function penuh(JadwalService $jadwal, array $beban, int $jam, int $blok): bool
    {
        for ($i = 0; $i < $blok; $i++) {
            if (($beban[$jam + $i] ?? 0) >= $jadwal->kapasitas()) {
                return true;
            }
        }

        return false;
    }
}
