<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenggunaSeeder extends Seeder
{
    public function run(): void
{
    \App\Models\Pengguna::insert([
        [
            'nama' => 'Ahmad Fauzi',
            'email' => 'ahmad@example.com',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 1',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'nama' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'telepon' => '081298765432',
            'alamat' => 'Jl. Sudirman No. 5',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
}
}
