<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = ['kode', 'reservasi_id', 'jumlah', 'metode', 'dibayar_pada', 'dicatat_oleh'];

    protected $casts = ['dibayar_pada' => 'datetime'];

    public function reservasi(): BelongsTo
    {
        return $this->belongsTo(Reservasi::class);
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
