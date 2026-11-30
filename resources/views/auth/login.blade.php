@extends('layouts.app')
@section('judul', 'Masuk')
@section('isi')
<div class="card" style="max-width:460px;display:grid;gap:14px">
    <h2>Masuk</h2>
    <form method="POST" action="{{ route('login') }}" style="display:grid;gap:12px">@csrf
        <label for="email">Email<input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>@error('email')<span class="err">{{ $message }}</span>@enderror</label>
        <label for="password">Kata sandi<input id="password" type="password" name="password" required>@error('password')<span class="err">{{ $message }}</span>@enderror</label>
        <label style="display:flex;gap:8px;align-items:center;font-weight:400"><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
        <button class="btn pri" type="submit">Masuk</button>
    </form>
    <p class="muted small">Belum punya akun? <a href="{{ route('daftar') }}">Daftar sebagai pelanggan</a>.</p>
</div>
@endsection
