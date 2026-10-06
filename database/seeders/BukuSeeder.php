<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
   public function run(): void
{
    \App\Models\Buku::insert([
        [
            'judul' => 'Laravel Dasar',
            'penulis' => 'Budi Santoso',
            'penerbit' => 'Penerbit Buku',
            'isbn' => '9786020001',
            'stok' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'judul' => 'PHP untuk Pemula',
            'penulis' => 'Siti Aminah',
            'penerbit' => 'Penerbit Ilmu',
            'isbn' => '9786020002',
            'stok' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
}
}
