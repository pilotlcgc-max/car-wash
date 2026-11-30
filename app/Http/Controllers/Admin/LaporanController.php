<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\PesanValidasi;
use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    use PesanValidasi;

    public function index(Request $request)
    {
        return view('admin.laporan.index', $this->data($request));
    }

    /** Halaman versi cetak. Gunakan tombol Cetak lalu pilih "Simpan sebagai PDF" bila perlu. */
    public function cetak(Request $request)
    {
        return view('admin.laporan.cetak', $this->data($request));
    }

    /**
     * Rekap pendapatan berdasarkan periode tertentu (ruang lingkup nomor 6):
     * harian, bulanan, atau rentang tanggal bebas.
     */
    private function data(Request $request): array
    {
        $in = $request->validate([
            'mode' => ['nullable', 'in:harian,bulanan,periode'],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'bulan' => ['nullable', 'date_format:Y-m'],
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d'],
        ], $this->pesan(), $this->atribut());

        $mode = $in['mode'] ?? 'harian';
        $tanggal = $in['tanggal'] ?? now()->toDateString();
        $bulan = $in['bulan'] ?? now()->format('Y-m');
        $dari = $in['dari'] ?? now()->startOfMonth()->toDateString();
        $sampai = $in['sampai'] ?? now()->toDateString();
        if ($dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $query = Transaksi::with('reservasi')->orderBy('dibayar_pada');
        $awal = null;

        if ($mode === 'harian') {
            $query->whereDate('dibayar_pada', $tanggal);
            $judul = 'Laporan Harian, ' . Carbon::parse($tanggal)->translatedFormat('l, d F Y');
        } elseif ($mode === 'bulanan') {
            $awal = Carbon::createFromFormat('Y-m-d', $bulan . '-01')->startOfMonth();
            $query->whereBetween('dibayar_pada', [$awal, $awal->copy()->endOfMonth()]);
            $judul = 'Laporan Bulanan, ' . $awal->translatedFormat('F Y');
        } else {
            $query->whereBetween('dibayar_pada', [
                Carbon::parse($dari)->startOfDay(),
                Carbon::parse($sampai)->endOfDay(),
            ]);
            $judul = 'Laporan Periode, ' . Carbon::parse($dari)->translatedFormat('d F Y')
                . ' sampai ' . Carbon::parse($sampai)->translatedFormat('d F Y');
        }

        $transaksi = $query->get();

        $perLayanan = $transaksi
            ->groupBy(fn ($t) => $t->reservasi->layanan_nama)
            ->map(fn ($g) => ['jumlah' => $g->count(), 'total' => $g->sum('jumlah')])
            ->sortByDesc('total');

        $perHari = [];
        if ($mode === 'bulanan') {
            for ($d = 1; $d <= $awal->daysInMonth; $d++) {
                $perHari[$d] = $transaksi->filter(fn ($t) => (int) $t->dibayar_pada->format('j') === $d)->sum('jumlah');
            }
        }

        return [
            'mode' => $mode, 'tanggal' => $tanggal, 'bulan' => $bulan, 'dari' => $dari, 'sampai' => $sampai,
            'judul' => $judul, 'transaksi' => $transaksi, 'total' => $transaksi->sum('jumlah'),
            'perLayanan' => $perLayanan, 'perHari' => $perHari,
        ];
    }
}
