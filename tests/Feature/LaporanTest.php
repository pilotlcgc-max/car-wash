<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\User;
use App\Services\JadwalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'email' => 'admin@test.test', 'phone' => '0', 'password' => 'rahasia', 'role' => 'admin']);
    }

    private function bayar(User $u, Layanan $l, string $tanggal, int $jam): void
    {
        $r = app(JadwalService::class)->simpan($u, $l, [
            'tanggal' => $tanggal, 'jam_mulai' => $jam, 'status' => 'selesai',
            'nama_pelanggan' => 'Uji', 'no_hp' => '0811', 'plat_nomor' => 'DK 1 A',
        ]);
        $r->bayar($u, now()->parse($tanggal)->setTime($jam + 1, 0));
    }

    public function test_laporan_periode_menjumlahkan_transaksi_dalam_rentang(): void
    {
        $admin = $this->admin();
        $l = Layanan::create(['nama' => 'Cuci', 'kategori' => 'mobil', 'harga' => 50000, 'durasi_menit' => 45, 'aktif' => true]);

        $this->bayar($admin, $l, '2026-03-01', 9);
        $this->bayar($admin, $l, '2026-03-05', 9);
        $this->bayar($admin, $l, '2026-03-20', 9); // di luar rentang

        $this->actingAs($admin)
            ->get('/admin/laporan?mode=periode&dari=2026-03-01&sampai=2026-03-10')
            ->assertOk()
            ->assertSee('Rp100.000')
            ->assertDontSee('Rp150.000');
    }

    public function test_laporan_harian_dan_bulanan_terbuka(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/laporan?mode=harian')->assertOk();
        $this->actingAs($admin)->get('/admin/laporan?mode=bulanan')->assertOk();
        $this->actingAs($admin)->get('/admin/laporan/cetak?mode=periode')->assertOk();
    }
}
