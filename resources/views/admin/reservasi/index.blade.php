@extends('layouts.app')
@section('judul', 'Data Reservasi')
@section('isi')
<div class="head">
    <div><h2>Data reservasi</h2><p>Ubah status sesuai progres pengerjaan. Pembayaran dicatat setelah layanan selesai.</p></div>
    <form method="GET" class="filter">
        <label for="tanggal">Tanggal<input id="tanggal" type="date" name="tanggal" value="{{ $tanggal }}"></label>
        <label for="status">Status
            <select id="status" name="status">
                <option value="semua">Semua</option>
                @foreach (\App\Models\Reservasi::LABEL as $k => $v)<option value="{{ $k }}" @selected($status === $k)>{{ $v }}</option>@endforeach
            </select>
        </label>
        <button class="btn" type="submit">Tampilkan</button>
    </form>
</div>
<div class="card tbl">
@if ($reservasi->isEmpty())
    <div class="empty">Tidak ada reservasi pada tanggal dan status ini.</div>
@else
<table>
    <thead><tr><th>Kode</th><th>Jam</th><th>Pelanggan</th><th>Layanan</th><th class="num">Harga</th><th>Status</th><th>Bayar</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($reservasi as $r)
        <tr>
            <td><b>{{ $r->kode }}</b></td>
            <td>{{ $r->jam_label }}</td>
            <td>{{ $r->nama_pelanggan }}<br><span class="muted small">{{ $r->no_hp }} · {{ $r->plat_nomor }}</span></td>
            <td>{{ $r->layanan_nama }}</td>
            <td class="num">@rupiah($r->harga)</td>
            <td><span class="pill s-{{ $r->status }}">{{ $r->status_label }}</span></td>
            <td><span class="pill {{ $r->lunas ? 's-lunas' : 's-belum' }}">{{ $r->lunas ? 'Lunas' : 'Belum bayar' }}</span></td>
            <td><div class="acts">
                @if ($r->statusBerikut())
                    <form method="POST" action="{{ route('admin.reservasi.status', $r) }}">@csrf @method('PATCH')
                        <button class="btn sm pri" type="submit">{{ ['menunggu' => 'Konfirmasi', 'dikonfirmasi' => 'Mulai cuci', 'dikerjakan' => 'Selesaikan'][$r->status] }}</button></form>
                @endif
                @if ($r->bisaDibayar())
                    <form method="POST" action="{{ route('admin.reservasi.bayar', $r) }}">@csrf<button class="btn sm pri" type="submit">Terima bayar</button></form>
                @endif
                @if ($r->bisaDibatalkan())
                    <form method="POST" action="{{ route('admin.reservasi.batal', $r) }}">@csrf<button class="btn sm danger" type="submit">Batalkan</button></form>
                @endif
            </div></td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
</div>
@endsection
