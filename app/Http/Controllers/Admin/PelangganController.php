<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = User::where('role', 'pelanggan')
            ->withCount(['reservasi as jumlah_reservasi' => fn ($q) => $q->where('status', '!=', 'dibatalkan')])
            ->withSum(['reservasi as total_belanja' => fn ($q) => $q->where('lunas', true)], 'harga')
            ->withMax('reservasi as terakhir', 'tanggal')
            ->orderBy('name')
            ->get();

        return view('admin.pelanggan', compact('pelanggan'));
    }
}
