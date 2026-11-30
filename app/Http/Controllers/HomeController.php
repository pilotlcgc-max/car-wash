<?php

namespace App\Http\Controllers;

use App\Models\Layanan;

class HomeController extends Controller
{
    public function index()
    {
        $layanan = Layanan::aktif()->orderBy('kategori', 'desc')->orderBy('harga')->get();

        return view('home', compact('layanan'));
    }
}
