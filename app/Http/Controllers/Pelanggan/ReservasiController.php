<?php

namespace App\Http\Controllers\Pelanggan;

use App\Exceptions\SlotPenuhException;
use App\Http\Controllers\Concerns\PesanValidasi;
use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Reservasi;
use App\Services\JadwalService;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    use PesanValidasi;

    public function create(Request $request)
    {
        $layanan = Layanan::aktif()->orderBy('kategori', 'desc')->orderBy('harga')->get();
        $maks = now()->addDays((int) config('carwash.maks_hari_muka'))->toDateString();

        return view('pelanggan.reservasi-baru', [
            'layanan' => $layanan,
            'pilihan' => (int) $request->query('layanan', old('layanan_id', 0)),
            'minTanggal' => now()->toDateString(),
            'maksTanggal' => $maks,
        ]);
    }

    /** Endpoint JSON: daftar jam beserta ketersediaannya. */
    public function slot(Request $request, JadwalService $jadwal)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'layanan_id' => ['required', 'exists:layanan,id'],
        ], $this->pesan(), $this->atribut());

        $layanan = Layanan::aktif()->findOrFail($data['layanan_id']);

        return response()->json($jadwal->daftarSlot($data['tanggal'], $layanan));
    }

    public function store(Request $request, JadwalService $jadwal)
    {
        $maks = now()->addDays((int) config('carwash.maks_hari_muka'))->toDateString();

        $data = $request->validate([
            'layanan_id' => ['required', 'exists:layanan,id'],
            'tanggal' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:' . $maks],
            'jam_mulai' => ['required', 'integer'],
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'plat_nomor' => ['required', 'string', 'max:15'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], $this->pesan(), $this->atribut());

        $layanan = Layanan::aktif()->findOrFail($data['layanan_id']);

        try {
            $reservasi = $jadwal->buat($request->user(), $layanan, $data);
        } catch (SlotPenuhException $e) {
            return back()->withInput()->withErrors(['jam_mulai' => $e->getMessage()]);
        }

        return redirect()->route('reservasi.index')
            ->with('sukses', "Reservasi berhasil. Kode Anda {$reservasi->kode}, {$reservasi->tanggal->translatedFormat('d F Y')} pukul {$reservasi->jam_label}.");
    }

    public function index(Request $request)
    {
        $reservasi = $request->user()->reservasi()
            ->orderByDesc('tanggal')->orderByDesc('jam_mulai')->get();

        return view('pelanggan.reservasi-saya', compact('reservasi'));
    }

    public function batal(Request $request, Reservasi $reservasi)
    {
        abort_unless($reservasi->user_id === $request->user()->id, 403);

        if (!$reservasi->bisaDibatalkan()) {
            return back()->with('galat', 'Reservasi yang sudah dikerjakan tidak bisa dibatalkan.');
        }

        $reservasi->update(['status' => 'dibatalkan']);

        return back()->with('sukses', "Reservasi {$reservasi->kode} dibatalkan.");
    }
}
