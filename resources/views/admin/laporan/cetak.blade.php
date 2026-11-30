<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>{{ $judul }}</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<style>body{background:#fff;color:#000;padding:24px;max-width:900px;margin:0 auto}table{font-size:.85rem}th,td{border-bottom:1px solid #999}</style></head>
<body>
<div class="noprint" style="margin-bottom:16px"><button class="btn pri" onclick="window.print()">Cetak</button></div>
<h2>{{ config('carwash.nama') }}</h2>
<p>{{ config('carwash.alamat') }}</p>
<h3 style="margin:14px 0 8px">{{ $judul }}</h3>
<p>Total pendapatan: <b>@rupiah($total)</b> dari {{ $transaksi->count() }} transaksi.</p>
<div class="tbl" style="margin-top:12px"><table>
    <thead><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Layanan</th><th class="num">Total</th></tr></thead>
    <tbody>
    @foreach ($transaksi as $t)
        <tr><td>{{ $t->kode }}</td><td>{{ $t->dibayar_pada->translatedFormat('d M Y H:i') }}</td><td>{{ $t->reservasi->nama_pelanggan }}</td><td>{{ $t->reservasi->layanan_nama }}</td><td class="num">@rupiah($t->jumlah)</td></tr>
    @endforeach
    </tbody>
</table></div>
<h3 style="margin:18px 0 8px">Rekap per layanan</h3>
<table><thead><tr><th>Layanan</th><th class="num">Jumlah</th><th class="num">Pendapatan</th></tr></thead><tbody>
@foreach ($perLayanan as $nama => $x)<tr><td>{{ $nama }}</td><td class="num">{{ $x['jumlah'] }}</td><td class="num">@rupiah($x['total'])</td></tr>@endforeach
</tbody></table>
<p class="muted small" style="margin-top:16px">Dicetak {{ now()->translatedFormat('d F Y H:i') }} WITA</p>
</body></html>
