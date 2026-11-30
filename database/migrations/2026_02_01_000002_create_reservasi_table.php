<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->nullable()->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('layanan_id')->constrained('layanan')->restrictOnDelete();
            $table->string('nama_pelanggan', 100);
            $table->string('no_hp', 20);
            $table->string('plat_nomor', 15);
            // Salinan data layanan saat reservasi dibuat, supaya laporan lama tidak berubah
            // ketika harga atau nama layanan diubah admin.
            $table->string('layanan_nama', 100);
            $table->unsignedInteger('harga');
            $table->unsignedSmallInteger('durasi_menit');
            $table->date('tanggal');
            $table->unsignedTinyInteger('jam_mulai');            // jam bulat, misal 10 = 10:00
            $table->unsignedTinyInteger('jumlah_jam')->default(1); // jam yang ditempati layanan
            $table->string('status', 20)->default('menunggu');   // menunggu|dikonfirmasi|dikerjakan|selesai|dibatalkan
            $table->boolean('lunas')->default(false);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['tanggal', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
