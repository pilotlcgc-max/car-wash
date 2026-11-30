<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    /** Urutan alur pengerjaan. "dibatalkan" berada di luar alur. */
    public const ALUR = ['menunggu', 'dikonfirmasi', 'dikerjakan', 'selesai'];

    public const LABEL = [
        'menunggu'     => 'Menunggu',
        'dikonfirmasi' => 'Dikonfirmasi',
        'dikerjakan'   => 'Dikerjakan',
        'selesai'      => 'Selesai',
        'dibatalkan'   => 'Dibatalkan',
    ];

    protected $fillable = [
        'kode', 'user_id', 'layanan_id', 'nama_pelanggan', 'no_hp', 'plat_nomor',
        'layanan_nama', 'harga', 'durasi_menit', 'tanggal', 'jam_mulai', 'jumlah_jam',
        'status', 'lunas', 'catatan',
    ];

    protected $casts = ['tanggal' => 'date', 'lunas' => 'boolean'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }

    public function transaksi(): HasOne
    {
        return $this->hasOne(Transaksi::class);
    }

    public function getJamLabelAttribute(): string
    {
        return sprintf('%02d:00', $this->jam_mulai);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::LABEL[$this->status] ?? $this->status;
    }

    public function statusBerikut(): ?string
    {
        $i = array_search($this->status, self::ALUR, true);
        return ($i === false || $i >= count(self::ALUR) - 1) ? null : self::ALUR[$i + 1];
    }

    public function bisaDibatalkan(): bool
    {
        return in_array($this->status, ['menunggu', 'dikonfirmasi'], true);
    }

    public function bisaDibayar(): bool
    {
        return $this->status === 'selesai' && !$this->lunas;
    }

    /** Catat pembayaran tunai di lokasi dan buat data transaksi. */
    public function bayar(?User $kasir = null, ?Carbon $waktu = null): Transaksi
    {
        return DB::transaction(function () use ($kasir, $waktu) {
            $trx = Transaksi::create([
                'reservasi_id' => $this->id,
                'jumlah' => $this->harga,
                'metode' => 'tunai',
                'dibayar_pada' => $waktu ?? now(),
                'dicatat_oleh' => $kasir?->id,
            ]);
            $trx->kode = 'TRX-' . str_pad((string) $trx->id, 5, '0', STR_PAD_LEFT);
            $trx->save();

            $this->update(['lunas' => true]);

            return $trx;
        });
    }
}
