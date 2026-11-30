@extends('layouts.app')
@section('judul', 'Data Layanan')
@section('isi')
<div class="head"><div><h2>Data layanan</h2><p>Perubahan harga tidak mengubah reservasi lama, karena harga disimpan saat reservasi dibuat.</p></div>
    <a class="btn pri" href="{{ route('admin.layanan.create') }}">Tambah layanan</a></div>
<div class="card tbl"><table>
    <thead><tr><th>Nama</th><th>Kendaraan</th><th class="num">Harga</th><th class="num">Durasi</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($layanan as $l)
        <tr>
            <td>{{ $l->nama }}</td><td>{{ ucfirst($l->kategori) }}</td>
            <td class="num">@rupiah($l->harga)</td><td class="num">{{ $l->durasi_menit }} menit</td>
            <td><span class="pill {{ $l->aktif ? 's-selesai' : 's-belum' }}">{{ $l->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td><div class="acts">
                <a class="btn sm" href="{{ route('admin.layanan.edit', $l) }}">Ubah</a>
                <form method="POST" action="{{ route('admin.layanan.destroy', $l) }}" onsubmit="return confirm('Hapus layanan {{ $l->nama }}?')">@csrf @method('DELETE')<button class="btn sm danger" type="submit">Hapus</button></form>
            </div></td>
        </tr>
    @endforeach
    </tbody>
</table></div>
@endsection
