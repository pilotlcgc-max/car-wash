<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = ['nama', 'kategori', 'harga', 'durasi_menit', 'deskripsi', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    /** Jumlah jam yang ditempati layanan ini (dibulatkan ke atas). */
    public function blok(): int
    {
        return max(1, (int) ceil($this->durasi_menit / 60));
    }

    public function reservasi(): HasMany
    {
        return $this->hasMany(Reservasi::class);
    }
}
