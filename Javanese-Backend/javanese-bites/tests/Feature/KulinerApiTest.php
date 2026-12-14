<?php

namespace Tests\Feature;

use App\Models\Daerah;
use App\Models\Kategori;
use App\Models\Kuliner;
use App\Models\Provinsi;
use App\Models\Resep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class KulinerApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_kuliners_can_be_searched_and_filtered_by_daerah(): void
    {
        $provinsi = Provinsi::create(['nama_provinsi' => 'DI Yogyakarta']);
        $daerah = Daerah::create([
            'id_provinsi' => $provinsi->id_provinsi,
            'nama_daerah' => 'Yogyakarta',
            'jenis_daerah' => 'Kota',
        ]);
        $kategori = Kategori::create(['nama_kategori' => 'Makanan utama']);

        Kuliner::create([
            'id_kategori' => $kategori->id_kategori,
            'id_daerah' => $daerah->id_daerah,
            'nama_kuliner' => 'Gudeg',
            'sejarah' => 'Masakan khas Yogyakarta',
        ]);
        Kuliner::create([
            'id_kategori' => $kategori->id_kategori,
            'nama_kuliner' => 'Rawon',
            'sejarah' => 'Masakan Jawa Timur',
        ]);

        $this->getJson('/api/kuliners?q=gudeg&daerah=Yogyakarta')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Gudeg')
            ->assertJsonPath('data.0.location.district', 'Yogyakarta')
            ->assertJsonCount(1, 'data');
    }

    public function test_kuliner_detail_includes_its_recipe(): void
    {
        $kuliner = Kuliner::create([
            'nama_kuliner' => 'Gudeg',
            'sejarah' => 'Masakan khas Yogyakarta',
        ]);

        Resep::create([
            'id_kuliner' => $kuliner->id_kuliner,
            'bahan' => 'Nangka muda',
            'cara_pembuatan' => 'Masak perlahan hingga empuk',
        ]);

        $this->getJson("/api/kuliners/{$kuliner->id_kuliner}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Gudeg')
            ->assertJsonPath('data.recipe.ingredients', 'Nangka muda')
            ->assertJsonPath('data.recipe.steps', 'Masak perlahan hingga empuk');
    }

    public function test_detail_reads_normalized_recipe_history_and_review_tables(): void
    {
        Schema::create('bahan_kuliner', function (Blueprint $table): void {
            $table->id('id_bahan');
            $table->unsignedBigInteger('id_resep');
            $table->string('nama_bahan');
            $table->string('jumlah');
        });
        Schema::create('langkah_resep', function (Blueprint $table): void {
            $table->id('id_langkah');
            $table->unsignedBigInteger('id_resep');
            $table->unsignedInteger('nomor_langkah');
            $table->text('instruksi');
        });
        Schema::create('sejarah_kuliner', function (Blueprint $table): void {
            $table->id('id_sejarah');
            $table->unsignedBigInteger('id_kuliner');
            $table->text('sejarah');
        });

        $food = Kuliner::create([
            'nama_kuliner' => 'Nasi Ampok',
            'sejarah' => 'Sejarah singkat dari katalog.',
        ]);
        $recipe = Resep::create([
            'id_kuliner' => $food->id_kuliner,
            'bahan' => 'Data lama',
            'cara_pembuatan' => 'Langkah lama',
        ]);
        \App\Models\BahanKuliner::create([
            'id_resep' => $recipe->id_resep,
            'nama_bahan' => 'Jagung',
            'jumlah' => '2 tongkol',
        ]);
        \App\Models\LangkahResep::create([
            'id_resep' => $recipe->id_resep,
            'nomor_langkah' => 1,
            'instruksi' => 'Kukus jagung hingga matang.',
        ]);
        \App\Models\SejarahKuliner::create([
            'id_kuliner' => $food->id_kuliner,
            'sejarah' => 'Catatan sejarah tambahan.',
        ]);
        \App\Models\Ulasan::create([
            'id_kuliner' => $food->id_kuliner,
            'nama_pengguna' => 'Ayu',
            'rating' => 5,
            'komentar' => 'Rasanya enak.',
        ]);

        $this->getJson("/api/kuliners/{$food->id_kuliner}")
            ->assertOk()
            ->assertJsonPath('data.history_entries.1', 'Catatan sejarah tambahan.')
            ->assertJsonPath('data.recipe.ingredients.0.name', 'Jagung')
            ->assertJsonPath('data.recipe.ingredients.0.amount', '2 tongkol')
            ->assertJsonPath('data.recipe.steps.0.instruction', 'Kukus jagung hingga matang.')
            ->assertJsonPath('data.review_count', 1)
            ->assertJsonPath('data.average_rating', 5)
            ->assertJsonPath('data.reviews.0.name', 'Ayu');
    }

    public function test_kuliner_can_be_found_by_a_name_slug(): void
    {
        Kuliner::create(['nama_kuliner' => 'Lumpia Semarang']);

        $this->getJson('/api/kuliners/slug/lumpia-semarang')
            ->assertOk()
            ->assertJsonPath('data.name', 'Lumpia Semarang');
    }

    public function test_public_api_allows_cross_origin_frontend_requests(): void
    {
        $this->getJson('/api/kuliners', ['Origin' => 'http://localhost:5500'])
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', '*');
    }

    public function test_directory_api_returns_provinces_and_regions_from_database(): void
    {
        $province = Provinsi::create(['nama_provinsi' => 'Jawa Tengah']);
        $region = Daerah::create([
            'id_provinsi' => $province->id_provinsi,
            'nama_daerah' => 'Semarang',
            'jenis_daerah' => 'Kota',
        ]);

        $this->getJson('/api/provinsis')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Jawa Tengah')
            ->assertJsonPath('data.0.regions.0.name', 'Semarang');

        $this->getJson('/api/daerahs?provinsi_id='.$province->id_provinsi)
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Semarang')
            ->assertJsonPath('data.0.type', 'Kota')
            ->assertJsonPath('data.0.culinary_count', 0)
            ->assertJsonCount(0, 'data.0.kuliners');
    }

    public function test_directory_api_includes_food_names_and_regions_without_food(): void
    {
        $province = Provinsi::create(['nama_provinsi' => 'Jawa Tengah']);
        $semarang = Daerah::create([
            'id_provinsi' => $province->id_provinsi,
            'nama_daerah' => 'Semarang',
            'jenis_daerah' => 'Kota',
        ]);
        Daerah::create([
            'id_provinsi' => $province->id_provinsi,
            'nama_daerah' => 'Temanggung',
            'jenis_daerah' => 'Kabupaten',
        ]);
        Kuliner::create([
            'id_daerah' => $semarang->id_daerah,
            'nama_kuliner' => 'Lumpia Semarang',
        ]);

        $this->getJson('/api/daerahs?provinsi_id='.$province->id_provinsi)
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.kuliners.0.name', 'Lumpia Semarang')
            ->assertJsonPath('data.0.culinary_count', 1)
            ->assertJsonPath('data.1.name', 'Temanggung')
            ->assertJsonPath('data.1.culinary_count', 0)
            ->assertJsonCount(0, 'data.1.kuliners');
    }

    public function test_java_province_seeder_adds_every_region_without_duplicates(): void
    {
        $this->seed(\Database\Seeders\JavaProvinceDirectorySeeder::class);
        $this->seed(\Database\Seeders\JavaProvinceDirectorySeeder::class);

        $expectedCounts = [
            'Jawa Timur' => 38,
            'Jawa Tengah' => 35,
            'Jawa Barat' => 27,
        ];

        foreach ($expectedCounts as $provinceName => $expectedCount) {
            $province = Provinsi::query()
                ->where('nama_provinsi', $provinceName)
                ->firstOrFail();

            $this->assertSame($expectedCount, $province->daerah()->count());
        }

        $this->assertDatabaseCount('kota_kabupaten', 100);
    }
}
