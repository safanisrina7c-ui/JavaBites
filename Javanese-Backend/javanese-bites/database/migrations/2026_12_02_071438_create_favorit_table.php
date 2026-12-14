<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorit', function (Blueprint $table) {
            $table->id('id_favorit');

            // Relasi ke tabel users
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // INT harus sama dengan kuliner.id_kuliner
            $table->integer('id_kuliner');

            $table->foreign('id_kuliner')
                ->references('id_kuliner')
                ->on('kuliner')
                ->cascadeOnDelete();

            $table->timestamps();

            // Mencegah favorit ganda dari pengguna yang sama
            $table->unique(
                ['user_id', 'id_kuliner'],
                'favorit_user_kuliner_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorit');
    }
};
