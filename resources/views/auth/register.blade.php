@extends('layouts.app')
@section('judul', 'Daftar')
@section('isi')
<div class="card" style="max-width:520px;display:grid;gap:14px">
    <h2>Daftar akun pelanggan</h2>
    <form method="POST" action="{{ route('daftar') }}" style="display:grid;gap:12px">@csrf
        <label for="name">Nama lengkap<input id="name" name="name" value="{{ old('name') }}" required>@error('name')<span class="err">{{ $message }}</span>@enderror</label>
        <label for="email">Email<input id="email" type="email" name="email" value="{{ old('email') }}" required>@error('email')<span class="err">{{ $message }}</span>@enderror</label>
        <label for="phone">No. HP<input id="phone" name="phone" value="{{ old('phone') }}" inputmode="tel" required>@error('phone')<span class="err">{{ $message }}</span>@enderror</label>
        <label for="password">Kata sandi (minimal 6 karakter)<input id="password" type="password" name="password" required>@error('password')<span class="err">{{ $message }}</span>@enderror</label>
        <label for="password_confirmation">Ulangi kata sandi<input id="password_confirmation" type="password" name="password_confirmation" required></label>
        <button class="btn pri" type="submit">Daftar</button>
    </form>
    <p class="muted small">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>.</p>
</div>
@endsection
