<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Transaksi;
use App\Services\JadwalService;

class DashboardController extends Controller
{
    public function index(JadwalService $jadwal)
    {
        $hari = now()->toDateString();

        return view('admin.dashboard', [
            'hari' => now(),
            'hariIni' => Reservasi::where('tanggal', $hari)->where('status', '!=', 'dibatalkan')->orderBy('jam_mulai')->get(),
            'menunggu' => Reservasi::where('status', 'menunggu')->where('tanggal', '>=', $hari)->count(),
            'pendapatan' => Transaksi::whereDate('dibayar_pada', $hari)->sum('jumlah'),
            'beban' => $jadwal->beban($hari),
            'jadwal' => $jadwal,
        ]);
    }
}
