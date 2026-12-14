<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesan_bantuans', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->after('id')
                ->constrained('users')->nullOnDelete();
            $table->string('nama')->nullable()->after('user_id');
            $table->string('email')->nullable()->after('nama');
            $table->string('kategori')->nullable()->after('email');
            $table->string('subjek')->nullable()->after('kategori');
            $table->text('pesan')->nullable()->after('subjek');
            $table->string('status')->default('baru')->after('pesan');
        });

        Schema::create('balasan_pesan_bantuans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pesan_bantuan_id')
                ->constrained('pesan_bantuans')->cascadeOnDelete();
            $table->foreignId('admin_id')
                ->constrained('users')->cascadeOnDelete();
            $table->text('pesan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('balasan_pesan_bantuans');

        Schema::table('pesan_bantuans', function (Blueprint $table): void {
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'user_id',
                'nama',
                'email',
                'kategori',
                'subjek',
                'pesan',
                'status',
            ]);
        });
    }
};
