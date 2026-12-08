<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Owner
        User::create([
            'name' => 'Admin',
            'email' => 'admin@hiketech.com',
            'password' => Hash::make('admin123'),
            'role' => 'owner',
        ]);

        // Akun Karyawan
        User::create([
            'name' => 'Elisabet Wulan',
            'email' => 'karyawan@hiketech.com',
            'password' => Hash::make('karyawan123'),
            'role' => 'karyawan',
        ]);
    }
}
