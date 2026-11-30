@extends('layouts.app')
@section('judul', 'Data Pelanggan')
@section('isi')
<div class="head"><div><h2>Data pelanggan</h2><p>Akun pelanggan yang terdaftar beserta riwayat reservasinya.</p></div></div>
<div class="card tbl">
@if ($pelanggan->isEmpty())<div class="empty">Belum ada pelanggan terdaftar.</div>@else
<table>
    <thead><tr><th>Nama</th><th>Email</th><th>No. HP</th><th class="num">Reservasi</th><th class="num">Total belanja</th><th>Terakhir</th></tr></thead>
    <tbody>
    @foreach ($pelanggan as $p)
        <tr><td>{{ $p->name }}</td><td>{{ $p->email }}</td><td>{{ $p->phone }}</td><td class="num">{{ $p->jumlah_reservasi }}</td>
        <td class="num">@rupiah($p->total_belanja ?? 0)</td><td>{{ $p->terakhir ? \Illuminate\Support\Carbon::parse($p->terakhir)->translatedFormat('d M Y') : '-' }}</td></tr>
    @endforeach
    </tbody>
</table>@endif
</div>
@endsection
