<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->nullable()->unique();
            $table->foreignId('reservasi_id')->unique()->constrained('reservasi')->cascadeOnDelete();
            $table->unsignedInteger('jumlah');
            $table->string('metode', 20)->default('tunai'); // pembayaran langsung di lokasi
            $table->dateTime('dibayar_pada');
            $table->foreignId('dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('dibayar_pada');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
