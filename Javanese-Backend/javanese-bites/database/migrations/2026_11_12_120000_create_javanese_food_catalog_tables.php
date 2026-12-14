<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const METADATA_TABLE = 'javanese_bites_catalog_migration_metadata';

    public function up(): void
    {
        $catalogTables = [
            'provinsi',
            'kota_kabupaten',
            'kategori',
            'kuliner',
            'resep',
            'ulasan',
        ];
        $existingTables = array_filter($catalogTables, fn (string $table): bool => Schema::hasTable($table));

        if ($existingTables !== []) {
            if (count($existingTables) === count($catalogTables)) {
                return;
            }

            throw new RuntimeException(
                'The food catalog schema is partially present. No tables were changed; inspect the database before migrating.'
            );
        }

        Schema::create('provinsi', function (Blueprint $table): void {
            $table->id('id_provinsi');
            $table->string('nama_provinsi')->unique();
        });

        Schema::create('kota_kabupaten', function (Blueprint $table): void {
            $table->id('id_daerah');
            $table->foreignId('id_provinsi')
                ->nullable()
                ->constrained('provinsi', 'id_provinsi')
                ->nullOnDelete();
            $table->string('nama_daerah');
            $table->string('jenis_daerah')->nullable();
        });

        Schema::create('kategori', function (Blueprint $table): void {
            $table->id('id_kategori');
            $table->string('nama_kategori')->unique();
        });

        Schema::create('kuliner', function (Blueprint $table): void {
            $table->id('id_kuliner');
            $table->foreignId('id_kategori')
                ->nullable()
                ->constrained('kategori', 'id_kategori')
                ->nullOnDelete();
            $table->foreignId('id_daerah')
                ->nullable()
                ->constrained('kota_kabupaten', 'id_daerah')
                ->nullOnDelete();
            $table->string('nama_kuliner');
            $table->text('deskripsi')->nullable();
            $table->text('sejarah')->nullable();
        });

        Schema::create('resep', function (Blueprint $table): void {
            $table->id('id_resep');
            $table->foreignId('id_kuliner')
                ->unique()
                ->constrained('kuliner', 'id_kuliner')
                ->cascadeOnDelete();
            $table->text('bahan');
            $table->text('cara_pembuatan');
        });

        Schema::create('ulasan', function (Blueprint $table): void {
            $table->id('id_ulasan');
            $table->foreignId('id_kuliner')
                ->constrained('kuliner', 'id_kuliner')
                ->cascadeOnDelete();
            $table->string('nama_pengguna');
            $table->unsignedTinyInteger('rating');
            $table->text('komentar')->nullable();
        });

        Schema::create(self::METADATA_TABLE, function (Blueprint $table): void {
            $table->json('created_tables');
        });

        DB::table(self::METADATA_TABLE)->insert([
            'created_tables' => json_encode($catalogTables, JSON_THROW_ON_ERROR),
        ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable(self::METADATA_TABLE)) {
            return;
        }

        $createdTables = json_decode(
            DB::table(self::METADATA_TABLE)->value('created_tables'),
            true,
            flags: JSON_THROW_ON_ERROR
        );

        foreach (array_reverse($createdTables) as $table) {
            Schema::dropIfExists($table);
        }

        Schema::drop(self::METADATA_TABLE);
    }
};
