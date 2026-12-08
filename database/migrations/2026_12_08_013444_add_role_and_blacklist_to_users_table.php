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
        //ini untuk modifikasi tabel 'users':)
    Schema::table('users', function (Blueprint $table) {
        //ini untuk membuat kolom bernama role yan sisinya hanya boleh 3 orang berikut,
        //defaultnya pembeli saat ada user baru daftar dan diletakan di kolom password
        $table->enum('role', ['owner', 'karyawan', 'pembeli'])->default('pembeli')->after('password');
        //membuat kolom status, kalo true diblokir defaultnya false ntuk pembeli baru
        $table->boolean('is_blacklisted')->default(false)->after('role');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
