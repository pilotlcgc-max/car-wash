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
@endsection
