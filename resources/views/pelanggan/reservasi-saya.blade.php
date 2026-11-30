@extends('layouts.app')
@section('judul', 'Status Reservasi')
@section('isi')
<div class="head"><div><h2>Status reservasi</h2><p>Pantau reservasi Anda dari menunggu sampai selesai.</p></div>
    <a class="btn pri" href="{{ route('reservasi.create') }}">Reservasi baru</a></div>
<div class="card tbl">
@if ($reservasi->isEmpty())
    <div class="empty">Belum ada reservasi. Buat reservasi pertama Anda.</div>
@else
<table>
    <thead><tr><th>Kode</th><th>Jadwal</th><th>Layanan</th><th class="num">Harga</th><th>Status</th><th>Bayar</th><th></th></tr></thead>
    <tbody>
    @foreach ($reservasi as $r)
        <tr>
            <td><b>{{ $r->kode }}</b></td>
            <td>{{ $r->tanggal->translatedFormat('d M Y') }}<br><span class="muted small">{{ $r->jam_label }}</span></td>
            <td>{{ $r->layanan_nama }}<br><span class="muted small">{{ $r->plat_nomor }}</span></td>
            <td class="num">@rupiah($r->harga)</td>
            <td><span class="pill s-{{ $r->status }}">{{ $r->status_label }}</span></td>
            <td><span class="pill {{ $r->lunas ? 's-lunas' : 's-belum' }}">{{ $r->lunas ? 'Lunas' : 'Bayar di lokasi' }}</span></td>
            <td>@if ($r->bisaDibatalkan())
                <form method="POST" action="{{ route('reservasi.batal', $r) }}">@csrf<button class="btn sm danger" type="submit">Batalkan</button></form>
            @endif</td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
</div>
@endsection
