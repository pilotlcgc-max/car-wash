<?php

namespace Tests\Feature;

use App\Exceptions\SlotPenuhException;
use App\Models\Layanan;
use App\Models\User;
use App\Services\JadwalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservasiTest extends TestCase
{
    use RefreshDatabase;

    private function pelanggan(string $email = 'a@test.test'): User
    {
        return User::create(['name' => 'Uji', 'email' => $email, 'phone' => '0811', 'password' => 'rahasia', 'role' => 'pelanggan']);
    }

    private function layanan(int $durasi = 45): Layanan
    {
        return Layanan::create(['nama' => 'Cuci Mobil', 'kategori' => 'mobil', 'harga' => 50000, 'durasi_menit' => $durasi, 'aktif' => true]);
    }

    private function data(int $jam = 10): array
    {
        return ['tanggal' => now()->addDay()->toDateString(), 'jam_mulai' => $jam,
            'nama_pelanggan' => 'Uji', 'no_hp' => '0811', 'plat_nomor' => 'dk 1234 ab'];
    }

    public function test_reservasi_berhasil_dan_kode_dibuat(): void
    {
        $r = app(JadwalService::class)->buat($this->pelanggan(), $this->layanan(), $this->data());

        $this->assertSame('menunggu', $r->status);
        $this->assertStringStartsWith('HCW-', $r->kode);
        $this->assertSame('DK 1234 AB', $r->plat_nomor);
    }

    public function test_jam_penuh_ditolak_sesuai_kapasitas(): void
    {
        $jadwal = app(JadwalService::class);
        $l = $this->layanan();
        $kap = $jadwal->kapasitas();

        for ($i = 0; $i < $kap; $i++) {
            $jadwal->buat($this->pelanggan("p{$i}@test.test"), $l, $this->data());
        }

        $this->expectException(SlotPenuhException::class);
        $jadwal->buat($this->pelanggan('lebih@test.test'), $l, $this->data());
    }

    public function test_layanan_panjang_menempati_beberapa_jam(): void
    {
        $jadwal = app(JadwalService::class);
        $panjang = $this->layanan(120); // 2 jam
        $tanggal = now()->addDay()->toDateString();

        for ($i = 0; $i < $jadwal->kapasitas(); $i++) {
            $jadwal->buat($this->pelanggan("q{$i}@test.test"), $panjang, $this->data(10));
        }

        $beban = $jadwal->beban($tanggal);
        $this->assertSame($jadwal->kapasitas(), $beban[10]);
        $this->assertSame($jadwal->kapasitas(), $beban[11]);
        // Mulai jam 11 bentrok dengan jam 11 yang sudah penuh
        $this->assertSame(0, $jadwal->sisa($tanggal, 11, 1, $beban));
        // Jam 12 masih kosong
        $this->assertGreaterThan(0, $jadwal->sisa($tanggal, 12, 1, $beban));
    }

    public function test_tidak_bisa_melewati_jam_tutup(): void
    {
        $jadwal = app(JadwalService::class);
        $tanggal = now()->addDay()->toDateString();

        $this->assertSame(0, $jadwal->sisa($tanggal, $jadwal->tutup() - 1, 2, []));
    }

    public function test_reservasi_dibatalkan_membebaskan_jam(): void
    {
        $jadwal = app(JadwalService::class);
        $l = $this->layanan();
        $tanggal = now()->addDay()->toDateString();

        $rs = [];
        for ($i = 0; $i < $jadwal->kapasitas(); $i++) {
            $rs[] = $jadwal->buat($this->pelanggan("b{$i}@test.test"), $l, $this->data());
        }
        $this->assertSame(0, $jadwal->sisa($tanggal, 10, 1, $jadwal->beban($tanggal)));

        $rs[0]->update(['status' => 'dibatalkan']);
        $this->assertSame(1, $jadwal->sisa($tanggal, 10, 1, $jadwal->beban($tanggal)));
    }

    public function test_pembayaran_membuat_transaksi_dan_menandai_lunas(): void
    {
        $r = app(JadwalService::class)->buat($this->pelanggan(), $this->layanan(), $this->data());
        $r->update(['status' => 'selesai']);

        $trx = $r->fresh()->bayar();

        $this->assertTrue($r->fresh()->lunas);
        $this->assertSame(50000, $trx->jumlah);
        $this->assertStringStartsWith('TRX-', $trx->kode);
    }

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/reservasi/baru')->assertRedirect('/masuk');
        $this->get('/admin')->assertRedirect('/masuk');
    }

    public function test_pelanggan_tidak_bisa_membuka_halaman_admin(): void
    {
        $this->actingAs($this->pelanggan())->get('/admin')->assertForbidden();
    }

    public function test_admin_bisa_membuka_dashboard(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@test.test', 'phone' => '0', 'password' => 'rahasia', 'role' => 'admin']);

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_pelanggan_hanya_bisa_membatalkan_reservasi_sendiri(): void
    {
        $pemilik = $this->pelanggan('pemilik@test.test');
        $lain = $this->pelanggan('lain@test.test');
        $r = app(JadwalService::class)->buat($pemilik, $this->layanan(), $this->data());

        $this->actingAs($lain)->post("/reservasi/{$r->id}/batal")->assertForbidden();
        $this->actingAs($pemilik)->post("/reservasi/{$r->id}/batal")->assertRedirect();
        $this->assertSame('dibatalkan', $r->fresh()->status);
    }
}
