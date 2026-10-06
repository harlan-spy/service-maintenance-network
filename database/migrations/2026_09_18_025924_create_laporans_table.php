<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('judul');

            $table->text('deskripsi');

            $table->string('alamat');

            $table->string('perangkat');

            $table->enum('prioritas', [
                'Rendah',
                'Sedang',
                'Tinggi'
            ])->default('Sedang');

            $table->enum('status', [
                'Menunggu',
                'Diproses',
                'Selesai'
            ])->default('Menunggu');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};