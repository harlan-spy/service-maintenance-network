<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perbaikans', function (Blueprint $table) {

            $table->id();

            $table->foreignId('laporan_id')
                ->constrained('laporans')
                ->cascadeOnDelete();

            $table->foreignId('teknisi_id')
                ->constrained('teknisis')
                ->cascadeOnDelete();

            $table->text('perintah_admin')->nullable();

            $table->enum('status', [
                'Menunggu',
                'Diproses',
                'Selesai'
            ])->default('Menunggu');

            $table->text('catatan_teknisi')->nullable();

            $table->dateTime('tanggal_mulai')->nullable();

            $table->dateTime('tanggal_selesai')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perbaikans');
    }
};