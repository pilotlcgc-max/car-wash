<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\PesanValidasi;
use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    use PesanValidasi;

    public function index(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
            'status' => ['nullable', 'in:semua,' . implode(',', array_keys(Reservasi::LABEL))],
        ], $this->pesan(), $this->atribut());

        $tanggal = $data['tanggal'] ?? now()->toDateString();
        $status = $data['status'] ?? 'semua';

        $query = Reservasi::where('tanggal', $tanggal)->orderBy('jam_mulai')->orderBy('id');
        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        return view('admin.reservasi.index', [
            'reservasi' => $query->get(),
            'tanggal' => $tanggal,
            'status' => $status,
        ]);
    }

    /** Maju satu langkah pada alur: menunggu, dikonfirmasi, dikerjakan, selesai. */
    public function status(Reservasi $reservasi)
    {
        $berikut = $reservasi->statusBerikut();
        if (!$berikut) {
            return back()->with('galat', 'Reservasi ini sudah berada pada status akhir.');
        }

        $reservasi->update(['status' => $berikut]);

        return back()->with('sukses', "{$reservasi->kode} sekarang berstatus {$reservasi->status_label}.");
    }

    public function bayar(Request $request, Reservasi $reservasi)
    {
        if (!$reservasi->bisaDibayar()) {
            return back()->with('galat', 'Pembayaran hanya bisa dicatat untuk layanan yang sudah selesai dan belum lunas.');
        }

        $trx = $reservasi->bayar($request->user());

        return back()->with('sukses', "Pembayaran {$reservasi->kode} tercatat sebagai {$trx->kode}.");
    }

    public function batal(Reservasi $reservasi)
    {
        if (!$reservasi->bisaDibatalkan()) {
            return back()->with('galat', 'Reservasi yang sudah dikerjakan tidak bisa dibatalkan.');
        }

        $reservasi->update(['status' => 'dibatalkan']);

        return back()->with('sukses', "{$reservasi->kode} dibatalkan. Jamnya kembali tersedia.");
    }
}
