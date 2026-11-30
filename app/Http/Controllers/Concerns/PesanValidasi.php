<?php

namespace App\Http\Controllers\Concerns;

/** Pesan validasi berbahasa Indonesia yang dipakai bersama oleh semua controller. */
trait PesanValidasi
{
    protected function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format :attribute tidak valid.',
            'unique' => ':attribute sudah terdaftar.',
            'min.string' => ':attribute minimal :min karakter.',
            'max.string' => ':attribute maksimal :max karakter.',
            'min.numeric' => ':attribute minimal :min.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'date' => ':attribute bukan tanggal yang valid.',
            'date_format' => 'Format :attribute tidak valid.',
            'after_or_equal' => ':attribute tidak boleh sebelum hari ini.',
            'before_or_equal' => ':attribute melebihi batas reservasi.',
            'exists' => ':attribute tidak valid.',
            'integer' => ':attribute harus berupa angka bulat.',
            'numeric' => ':attribute harus berupa angka.',
            'in' => ':attribute tidak valid.',
        ];
    }

    protected function atribut(): array
    {
        return [
            'name' => 'Nama', 'email' => 'Email', 'phone' => 'No. HP', 'password' => 'Kata sandi',
            'layanan_id' => 'Layanan', 'tanggal' => 'Tanggal', 'jam_mulai' => 'Jam',
            'nama_pelanggan' => 'Nama', 'no_hp' => 'No. HP', 'plat_nomor' => 'Plat nomor',
            'nama' => 'Nama layanan', 'kategori' => 'Jenis kendaraan', 'harga' => 'Harga',
            'durasi_menit' => 'Durasi', 'bulan' => 'Bulan', 'mode' => 'Mode',
        ];
    }
}
