<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teknisis', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('nama');

            $table->string('no_hp');

            $table->string('spesialisasi')->nullable();

            $table->enum('status', [
                'Tersedia',
                'Sibuk'
            ])->default('Tersedia');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teknisis');
    }
};