@extends('layouts.app')
@section('judul', 'Dashboard Admin')
@section('isi')
<div class="head"><div><h2>Ringkasan hari ini</h2><p>{{ $hari->translatedFormat('l, d F Y') }}</p></div></div>
<div class="tiles">
    <div class="tile"><small>Reservasi hari ini</small><b>{{ $hariIni->count() }}</b></div>
    <div class="tile"><small>Menunggu konfirmasi</small><b>{{ $menunggu }}</b></div>
    <div class="tile"><small>Sedang dikerjakan</small><b>{{ $hariIni->where('status', 'dikerjakan')->count() }}</b></div>
    <div class="tile"><small>Pendapatan hari ini</small><b>@rupiah($pendapatan)</b></div>
</div>
<div class="split">
    <div class="card">
        <h3 style="margin-bottom:10px">Keterisian jam hari ini</h3>
        @for ($h = $jadwal->buka(); $h < $jadwal->tutup(); $h++)
            @php($n = $beban[$h] ?? 0)
            <div class="load {{ $n >= $jadwal->kapasitas() ? 'penuh' : '' }}">
                <span>{{ sprintf('%02d:00', $h) }}</span>
                <span class="track">@for ($i = 0; $i < $jadwal->kapasitas(); $i++)<i class="{{ $i < $n ? '' : 'e' }}"></i>@endfor</span>
                <span class="muted">{{ $n }}/{{ $jadwal->kapasitas() }} {{ $n >= $jadwal->kapasitas() ? 'penuh' : '' }}</span>
            </div>
        @endfor
    </div>
    <div class="card tbl">
        <h3 style="margin-bottom:10px">Antrean hari ini</h3>
        @if ($hariIni->isEmpty())<div class="empty">Belum ada reservasi hari ini.</div>@else
        <table><tbody>
        @foreach ($hariIni as $r)
            <tr><td>{{ $r->jam_label }}</td><td>{{ $r->nama_pelanggan }}<br><span class="muted small">{{ $r->layanan_nama }}</span></td><td><span class="pill s-{{ $r->status }}">{{ $r->status_label }}</span></td></tr>
        @endforeach
        </tbody></table>@endif
    </div>
</div>
@endsection
