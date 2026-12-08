<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {   
        //membuat tabel bernama products 
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->nullable(); // Misal: Lari, Sepeda, Camping
            $table->text('description')->nullable();//berisi penjelasan spesifikasi produk pake text biar bisa panjang
            $table->decimal('price', 12, 2);//12 tuh digitnya, lalu 2 tuh angka dibelakang koma
            $table->integer('stock')->default(0); //kalo stock ga diiisi defaultnya 0
            $table->string('image')->nullable(); // Menyimpan nama/link foto produk
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
