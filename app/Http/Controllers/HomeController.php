<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        $layanan = Layanan::aktif()->orderBy('kategori', 'desc')->orderBy('harga')->get();

        return view('home', [
            'layanan' => $layanan,
            'galeri' => $this->galeri(),
        ]);
    }

    /**
     * Foto galeri dibaca dari folder public/images/galeri.
     * Nama file menjadi keterangan foto (cuci-mobil-premium.jpg menjadi "Cuci mobil premium").
     * File berawalan "contoh-" hanya ditampilkan bila belum ada foto asli di folder itu.
     */
    private function galeri(): array
    {
        $folder = public_path('images/galeri');
        if (!File::isDirectory($folder)) {
            return [];
        }

        $foto = collect(File::files($folder))
            ->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'], true))
            ->sortBy(fn ($f) => $f->getFilename(), SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $asli = $foto->reject(fn ($f) => str_starts_with($f->getFilename(), 'contoh-'));
        $contoh = $asli->isEmpty();

        return ($contoh ? $foto : $asli)
            ->take(24)
            ->map(fn ($f) => [
                'url' => asset('images/galeri/' . rawurlencode($f->getFilename())),
                'judul' => Str::of(pathinfo($f->getFilename(), PATHINFO_FILENAME))
                    ->replaceMatches('/^contoh-/', 'Foto contoh ')
                    ->replace(['-', '_'], ' ')->squish()->ucfirst()->toString(),
                'contoh' => $contoh,
            ])
            ->all();
    }
}
