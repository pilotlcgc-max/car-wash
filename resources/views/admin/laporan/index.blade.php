@extends('layouts.app')
@section('judul', 'Laporan')
@section('isi')
<div class="head">
    <div><h2>Laporan pendapatan</h2><p>Rekap transaksi pembayaran per hari, per bulan, atau per periode tertentu.</p></div>
    <form method="GET" class="filter" id="f">
        <label for="mode">Jenis
            <select id="mode" name="mode" onchange="document.getElementById('f').submit()">
                <option value="harian" @selected($mode === 'harian')>Harian</option>
                <option value="bulanan" @selected($mode === 'bulanan')>Bulanan</option>
                <option value="periode" @selected($mode === 'periode')>Periode tertentu</option>
            </select></label>
        @if ($mode === 'harian')
            <label for="tanggal">Tanggal<input id="tanggal" type="date" name="tanggal" value="{{ $tanggal }}"></label>
        @elseif ($mode === 'bulanan')
            <label for="bulan">Bulan<input id="bulan" type="month" name="bulan" value="{{ $bulan }}"></label>
        @else
            <label for="dari">Dari tanggal<input id="dari" type="date" name="dari" value="{{ $dari }}"></label>
            <label for="sampai">Sampai tanggal<input id="sampai" type="date" name="sampai" value="{{ $sampai }}"></label>
        @endif
        <button class="btn" type="submit">Tampilkan</button>
        <a class="btn pri" target="_blank" href="{{ route('admin.laporan.cetak', ['mode' => $mode, 'tanggal' => $tanggal, 'bulan' => $bulan, 'dari' => $dari, 'sampai' => $sampai]) }}">Versi cetak</a>
    </form>
</div>
<div class="tiles">
    <div class="tile"><small>Total pendapatan</small><b>@rupiah($total)</b></div>
    <div class="tile"><small>Jumlah transaksi</small><b>{{ $transaksi->count() }}</b></div>
    <div class="tile"><small>Rata-rata per transaksi</small><b>@rupiah($transaksi->count() ? $total / $transaksi->count() : 0)</b></div>
</div>
@if ($mode === 'bulanan')
    @php($maks = max(1, max($perHari ?: [0])))
    <div class="card"><h3 style="margin-bottom:8px">Pendapatan per hari</h3>
        <div class="chart" role="img" aria-label="Grafik pendapatan per hari">
            @foreach ($perHari as $d => $v)<div style="height:{{ max(1, round($v / $maks * 100)) }}%" title="Tanggal {{ $d }}: Rp{{ number_format($v, 0, ',', '.') }}"></div>@endforeach
        </div>
        <div class="chart-x">@foreach ($perHari as $d => $v)<span>{{ ($d === 1 || $d % 5 === 0) ? $d : '' }}</span>@endforeach</div>
    </div>
@endif
<div class="split">
    @if ($mode !== 'bulanan')
    <div class="card tbl"><h3 style="margin-bottom:8px">Transaksi</h3>
        @if ($transaksi->isEmpty())<div class="empty">Belum ada transaksi pada periode ini.</div>@else
        <table><thead><tr><th>Kode</th><th>Waktu</th><th>Pelanggan</th><th>Layanan</th><th class="num">Total</th></tr></thead><tbody>
        @foreach ($transaksi as $t)<tr><td>{{ $t->kode }}</td><td>{{ $t->dibayar_pada->format($mode === 'harian' ? 'H:i' : 'd M H:i') }}</td><td>{{ $t->reservasi->nama_pelanggan }}</td><td>{{ $t->reservasi->layanan_nama }}</td><td class="num">@rupiah($t->jumlah)</td></tr>@endforeach
        </tbody></table>@endif
    </div>
    @endif
    <div class="card tbl" @if ($mode === 'bulanan') style="grid-column:1/-1" @endif><h3 style="margin-bottom:8px">Per layanan</h3>
        @if ($perLayanan->isEmpty())<div class="empty">Tidak ada data.</div>@else
        <table><thead><tr><th>Layanan</th><th class="num">Jumlah</th><th class="num">Pendapatan</th></tr></thead><tbody>
        @foreach ($perLayanan as $nama => $x)<tr><td>{{ $nama }}</td><td class="num">{{ $x['jumlah'] }}</td><td class="num">@rupiah($x['total'])</td></tr>@endforeach
        </tbody></table>@endif
    </div>
</div>
@endsection
