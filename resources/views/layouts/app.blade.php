<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Reservasi') | {{ config('carwash.nama') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="top"><div class="wrap"><div class="bar">
    <a class="brand" href="{{ route('home') }}"><i>H</i>{{ config('carwash.nama') }}</a>
    <nav class="menu" aria-label="Menu utama">
        @auth
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}">Dashboard</a>
                <a href="{{ route('admin.reservasi.index') }}" class="{{ request()->routeIs('admin.reservasi.*') ? 'aktif' : '' }}">Reservasi</a>
                <a href="{{ route('admin.layanan.index') }}" class="{{ request()->routeIs('admin.layanan.*') ? 'aktif' : '' }}">Layanan</a>
                <a href="{{ route('admin.pelanggan.index') }}" class="{{ request()->routeIs('admin.pelanggan.*') ? 'aktif' : '' }}">Pelanggan</a>
                <a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan.*') ? 'aktif' : '' }}">Laporan</a>
            @else
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'aktif' : '' }}">Layanan</a>
                <a href="{{ route('reservasi.create') }}" class="{{ request()->routeIs('reservasi.create') ? 'aktif' : '' }}">Reservasi</a>
                <a href="{{ route('reservasi.index') }}" class="{{ request()->routeIs('reservasi.index') ? 'aktif' : '' }}">Status Reservasi</a>
            @endif
            <form method="POST" action="{{ route('keluar') }}" style="margin:0">@csrf<button type="submit">Keluar ({{ auth()->user()->name }})</button></form>
        @else
            <a href="{{ route('home') }}">Layanan</a>
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('daftar') }}">Daftar</a>
        @endauth
    </nav>
</div></div></header>
<div class="wrap"><main>
    @if (session('sukses'))<div class="msg ok" role="status">{{ session('sukses') }}</div>@endif
    @if (session('galat'))<div class="msg bad" role="alert">{{ session('galat') }}</div>@endif
    @yield('isi')
</main></div>
</body>
</html>
