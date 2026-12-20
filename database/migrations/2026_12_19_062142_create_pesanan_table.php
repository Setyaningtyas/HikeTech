<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pelanggan_id')
                  ->constrained('pelanggan')
                  ->cascadeOnDelete();

            $table->string('nomor_pesanan')->unique();

            $table->dateTime('tanggal_pesanan');

            $table->unsignedBigInteger('total_harga');

            $table->string('status_pesanan')->default('menunggu');

            $table->string('status_pembayaran')->default('belum_dibayar');

            $table->text('alamat_pengiriman');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};