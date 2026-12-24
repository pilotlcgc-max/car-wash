@extends('layouts.app')
@section('judul', 'Beranda')
@section('isi')
<section class="hero">
    <h1>Reservasi cuci kendaraan tanpa antre dan tanpa tanya jadwal lewat WhatsApp.</h1>
    <p>Pilih layanan, pilih jam yang masih kosong, lalu datang sesuai jadwal. Pembayaran dilakukan langsung di lokasi setelah cucian selesai.</p>
    <a class="btn" href="{{ route('reservasi.create') }}">Buat reservasi</a>
</section>
<div class="head"><div><h2>Daftar layanan</h2><p>{{ config('carwash.nama') }}, {{ config('carwash.alamat') }}. Buka {{ sprintf('%02d:00', config('carwash.jam_buka')) }} sampai {{ sprintf('%02d:00', config('carwash.jam_tutup')) }} WITA.</p></div></div>
<div class="grid">
@forelse ($layanan as $l)
    <div class="card" style="display:grid;gap:6px">
        <div style="display:flex;justify-content:space-between;gap:8px;align-items:baseline"><h3>{{ $l->nama }}</h3><span class="chip">{{ ucfirst($l->kategori) }}</span></div>
        <div class="price">@rupiah($l->harga)</div>
        <p class="muted small">Estimasi {{ $l->durasi_menit }} menit</p>
        @if ($l->deskripsi)<p class="small">{{ $l->deskripsi }}</p>@endif
        <a class="btn" href="{{ route('reservasi.create', ['layanan' => $l->id]) }}">Pesan layanan ini</a>
    </div>
@empty
    <div class="card empty">Belum ada layanan aktif.</div>
@endforelse
</div>

@if (count($galeri))
<section aria-labelledby="judul-galeri" style="display:grid;gap:14px">
    <div class="head"><div><h2 id="judul-galeri">Galeri</h2><p>Suasana dan hasil layanan di {{ config('carwash.nama') }}. Klik foto untuk memperbesar.</p></div></div>
    <div class="galeri">
        @foreach ($galeri as $i => $f)
            <figure class="galeri-item">
                <button type="button" data-i="{{ $i }}" aria-label="Perbesar foto: {{ $f['judul'] }}">
                    <img src="{{ $f['url'] }}" alt="{{ $f['judul'] }}" loading="lazy" width="800" height="600">
                </button>
                <figcaption>{{ $f['judul'] }}</figcaption>
            </figure>
        @endforeach
    </div>
    @if ($galeri[0]['contoh'] && auth()->check() && auth()->user()->isAdmin())
        <p class="msg ok small">Admin: ini foto contoh. Taruh foto asli di folder <code>public/images/galeri</code>, maka foto contoh otomatis tidak tampil.</p>
    @endif
</section>

<dialog id="lightbox" aria-label="Pratinjau foto">
    <button type="button" class="lb-tutup" id="lb-tutup" aria-label="Tutup">&times;</button>
    <button type="button" class="lb-nav lb-prev" id="lb-prev" aria-label="Foto sebelumnya">&#8249;</button>
    <figure><img id="lb-img" alt=""><figcaption id="lb-cap"></figcaption></figure>
    <button type="button" class="lb-nav lb-next" id="lb-next" aria-label="Foto berikutnya">&#8250;</button>
</dialog>
<script>
(function () {
    var foto = @json($galeri);
    var dlg = document.getElementById('lightbox');
    if (!dlg || !foto.length) { return; }
    var img = document.getElementById('lb-img'), cap = document.getElementById('lb-cap'), idx = 0;
    function tampil(i) {
        idx = (i + foto.length) % foto.length;
        img.src = foto[idx].url; img.alt = foto[idx].judul; cap.textContent = foto[idx].judul;
    }
    function buka(i) { tampil(i); if (typeof dlg.showModal === 'function') { dlg.showModal(); } else { dlg.setAttribute('open', ''); } }
    document.querySelectorAll('.galeri-item button').forEach(function (b) {
        b.addEventListener('click', function () { buka(parseInt(b.dataset.i, 10)); });
    });
    document.getElementById('lb-tutup').addEventListener('click', function () { dlg.close(); });
    document.getElementById('lb-prev').addEventListener('click', function () { tampil(idx - 1); });
    document.getElementById('lb-next').addEventListener('click', function () { tampil(idx + 1); });
    dlg.addEventListener('click', function (e) { if (e.target === dlg) { dlg.close(); } });
    document.addEventListener('keydown', function (e) {
        if (!dlg.open) { return; }
        if (e.key === 'ArrowLeft') { tampil(idx - 1); } else if (e.key === 'ArrowRight') { tampil(idx + 1); }
    });
})();
</script>
@endif
@endsection
