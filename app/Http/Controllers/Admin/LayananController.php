<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\PesanValidasi;
use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    use PesanValidasi;

    public function index()
    {
        return view('admin.layanan.index', [
            'layanan' => Layanan::orderBy('kategori', 'desc')->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.layanan.form', ['layanan' => new Layanan(['kategori' => 'mobil', 'durasi_menit' => 45, 'aktif' => true])]);
    }

    public function store(Request $request)
    {
        Layanan::create($this->validasi($request));

        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.form', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $layanan->update($this->validasi($request));

        return redirect()->route('admin.layanan.index')->with('sukses', 'Layanan diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        if ($layanan->reservasi()->exists()) {
            return back()->with('galat', 'Layanan ini sudah punya riwayat reservasi, jadi tidak bisa dihapus. Nonaktifkan saja lewat menu Ubah.');
        }

        $layanan->delete();

        return back()->with('sukses', 'Layanan dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'in:motor,mobil'],
            'harga' => ['required', 'integer', 'min:0'],
            'durasi_menit' => ['required', 'integer', 'min:15'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], $this->pesan(), $this->atribut());

        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
