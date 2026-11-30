@extends('layouts.app')
@section('judul', 'Buat Reservasi')
@section('isi')
<div class="head"><div><h2>Buat reservasi</h2><p>Jam yang sudah penuh otomatis tidak bisa dipilih, jadi jadwal tidak akan bentrok.</p></div></div>
@if ($errors->any())<div class="msg bad" role="alert">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
<form method="POST" action="{{ route('reservasi.store') }}" id="form" class="split">@csrf
    <div class="card" style="display:grid;gap:16px">
        <div class="fields">
            <label for="layanan_id">Layanan
                <select id="layanan_id" name="layanan_id" required>
                    @foreach ($layanan->groupBy('kategori') as $kat => $daftar)
                        <optgroup label="{{ ucfirst($kat) }}">
                        @foreach ($daftar as $l)
                            <option value="{{ $l->id }}" data-harga="{{ $l->harga }}" data-durasi="{{ $l->durasi_menit }}" data-nama="{{ $l->nama }}" @selected(($pilihan ?: $layanan->first()?->id) == $l->id)>{{ $l->nama }} (@rupiah($l->harga))</option>
                        @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </label>
            <label for="tanggal">Tanggal
                <input id="tanggal" type="date" name="tanggal" min="{{ $minTanggal }}" max="{{ $maksTanggal }}" value="{{ old('tanggal', $minTanggal) }}" required>
            </label>
        </div>
        <div>
            <label>Pilih jam (kapasitas {{ config('carwash.kapasitas') }} kendaraan per jam)</label>
            <div class="slots" id="slots" style="margin-top:6px"><span class="muted small">Memuat jam...</span></div>
            <input type="hidden" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai') }}">
        </div>
        <div class="fields">
            <label for="nama_pelanggan">Nama<input id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan', auth()->user()->name) }}" required></label>
            <label for="no_hp">No. HP<input id="no_hp" name="no_hp" inputmode="tel" value="{{ old('no_hp', auth()->user()->phone) }}" required></label>
            <label for="plat_nomor">Plat nomor<input id="plat_nomor" name="plat_nomor" placeholder="DK 1234 AB" value="{{ old('plat_nomor') }}" required></label>
        </div>
        <label for="catatan">Catatan (opsional)<input id="catatan" name="catatan" value="{{ old('catatan') }}" maxlength="255"></label>
    </div>
    <div class="card" style="align-self:start;display:grid;gap:12px">
        <h3>Ringkasan</h3>
        <div class="sum">
            <div><span class="muted">Layanan</span><span id="r-layanan">-</span></div>
            <div><span class="muted">Tanggal</span><span id="r-tanggal">-</span></div>
            <div><span class="muted">Jam</span><span id="r-jam">Belum dipilih</span></div>
            <div><span class="muted">Estimasi</span><span id="r-durasi">-</span></div>
            <div class="tot"><span>Total bayar di lokasi</span><span class="price" id="r-harga">-</span></div>
        </div>
        <button class="btn pri" type="submit" id="kirim" disabled>Kirim reservasi</button>
        <p class="muted small">Status awal reservasi adalah Menunggu. Admin akan mengonfirmasi.</p>
    </div>
</form>

<script>
(function () {
    var urlSlot = @json(route('reservasi.slot'));
    var $ = function (id) { return document.getElementById(id); };
    var sel = $('layanan_id'), tgl = $('tanggal'), box = $('slots'), jam = $('jam_mulai');

    function rupiah(n) { return 'Rp' + Number(n).toLocaleString('id-ID'); }

    function ringkasan() {
        var o = sel.options[sel.selectedIndex];
        $('r-layanan').textContent = o ? o.dataset.nama : '-';
        $('r-durasi').textContent = o ? o.dataset.durasi + ' menit' : '-';
        $('r-harga').textContent = o ? rupiah(o.dataset.harga) : '-';
        $('r-tanggal').textContent = tgl.value || '-';
        $('r-jam').textContent = jam.value ? String(jam.value).padStart(2, '0') + ':00' : 'Belum dipilih';
        $('kirim').disabled = !jam.value;
    }

    function gambar(daftar) {
        box.innerHTML = '';
        daftar.forEach(function (s) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'slot' + (String(jam.value) === String(s.jam) ? ' dipilih' : '');
            b.disabled = !s.tersedia;
            b.innerHTML = '<b>' + s.label + '</b><span>' + (s.tersedia ? 'Sisa ' + s.sisa : s.alasan) + '</span>';
            b.onclick = function () { jam.value = s.jam; gambar(daftar); ringkasan(); };
            box.appendChild(b);
        });
        // Jam yang dipilih sebelumnya tidak lagi tersedia untuk layanan atau tanggal baru
        var ada = daftar.some(function (s) { return String(s.jam) === String(jam.value) && s.tersedia; });
        if (!ada) { jam.value = ''; }
        ringkasan();
    }

    function muat() {
        if (!sel.value || !tgl.value) { return; }
        box.innerHTML = '<span class="muted small">Memuat jam...</span>';
        fetch(urlSlot + '?tanggal=' + encodeURIComponent(tgl.value) + '&layanan_id=' + encodeURIComponent(sel.value), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function (r) { return r.json(); }).then(gambar).catch(function () {
            box.innerHTML = '<span class="err">Gagal memuat jam. Muat ulang halaman.</span>';
        });
    }

    sel.addEventListener('change', function () { jam.value = ''; muat(); });
    tgl.addEventListener('change', function () { jam.value = ''; muat(); });
    muat();
})();
</script>
@endsection
