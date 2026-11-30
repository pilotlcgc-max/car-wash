@extends('layouts.app')
@section('judul', $layanan->exists ? 'Ubah Layanan' : 'Tambah Layanan')
@section('isi')
<div class="card" style="max-width:640px;display:grid;gap:14px">
    <h2>{{ $layanan->exists ? 'Ubah layanan' : 'Tambah layanan' }}</h2>
    <form method="POST" action="{{ $layanan->exists ? route('admin.layanan.update', $layanan) : route('admin.layanan.store') }}" style="display:grid;gap:12px">
        @csrf @if ($layanan->exists) @method('PUT') @endif
        <label for="nama">Nama layanan<input id="nama" name="nama" value="{{ old('nama', $layanan->nama) }}" required>@error('nama')<span class="err">{{ $message }}</span>@enderror</label>
        <div class="fields">
            <label for="kategori">Jenis kendaraan
                <select id="kategori" name="kategori">
                    @foreach (['mobil' => 'Mobil', 'motor' => 'Motor'] as $k => $v)<option value="{{ $k }}" @selected(old('kategori', $layanan->kategori) === $k)>{{ $v }}</option>@endforeach
                </select></label>
            <label for="harga">Harga (Rp)<input id="harga" type="number" name="harga" min="0" step="1000" value="{{ old('harga', $layanan->harga) }}" required>@error('harga')<span class="err">{{ $message }}</span>@enderror</label>
            <label for="durasi_menit">Durasi (menit)<input id="durasi_menit" type="number" name="durasi_menit" min="15" step="15" value="{{ old('durasi_menit', $layanan->durasi_menit) }}" required>@error('durasi_menit')<span class="err">{{ $message }}</span>@enderror</label>
        </div>
        <label for="deskripsi">Deskripsi (opsional)<input id="deskripsi" name="deskripsi" value="{{ old('deskripsi', $layanan->deskripsi) }}"></label>
        <label style="display:flex;gap:8px;align-items:center;font-weight:400"><input type="checkbox" name="aktif" value="1" @checked(old('aktif', $layanan->aktif))> Layanan aktif (tampil untuk pelanggan)</label>
        <div class="acts"><button class="btn pri" type="submit">Simpan</button><a class="btn" href="{{ route('admin.layanan.index') }}">Batal</a></div>
    </form>
</div>
@endsection
