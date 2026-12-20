<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_stok', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produk_id')
                  ->constrained('produk')
                  ->cascadeOnDelete();

            $table->foreignId('karyawan_id')
                  ->constrained('karyawan')
                  ->cascadeOnDelete();

            $table->integer('stok_sebelum');
            $table->integer('jumlah_perubahan');
            $table->integer('stok_sesudah');

            $table->string('jenis_perubahan', 20);
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_stok');
    }
};
