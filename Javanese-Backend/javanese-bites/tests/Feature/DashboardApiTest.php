<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-09 12:00:00');

        foreach ([
            'personal_access_tokens',
            'class_payments',
            'favorit',
            'chefs',
            'ulasan',
            'resep',
            'kuliner',
            'kategori',
            'kota_kabupaten',
            'provinsi',
            'users',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('username')->nullable()->unique();
            $table->string('email')->nullable()->unique();
            $table->string('password');
            $table->boolean('is_admin')->default(false);
            $table->timestamps();
        });

        Schema::create('personal_access_tokens', function (Blueprint $table): void {
            $table->id();
            $table->morphs('tokenable');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('provinsi', function (Blueprint $table): void {
            $table->id('id_provinsi');
            $table->string('nama_provinsi');
        });

        Schema::create('kota_kabupaten', function (Blueprint $table): void {
            $table->id('id_daerah');
            $table->unsignedBigInteger('id_provinsi')->nullable();
            $table->string('nama_daerah');
        });

        Schema::create('kategori', function (Blueprint $table): void {
            $table->id('id_kategori');
            $table->string('nama_kategori');
        });

        Schema::create('kuliner', function (Blueprint $table): void {
            $table->id('id_kuliner');
            $table->unsignedBigInteger('id_kategori')->nullable();
            $table->unsignedBigInteger('id_daerah')->nullable();
            $table->string('nama_kuliner');
        });

        Schema::create('resep', function (Blueprint $table): void {
            $table->id('id_resep');
            $table->unsignedBigInteger('id_kuliner');
        });

        Schema::create('ulasan', function (Blueprint $table): void {
            $table->id('id_ulasan');
            $table->unsignedBigInteger('id_kuliner');
            $table->string('nama_pengguna');
            $table->unsignedTinyInteger('rating');
            $table->date('tanggal_ulasan')->nullable();
        });

        Schema::create('chefs', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
        });

        Schema::create('favorit', function (Blueprint $table): void {
            $table->id('id_favorit');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('id_kuliner');
            $table->timestamps();
        });

        Schema::create('class_payments', function (Blueprint $table): void {
            $table->id();
            $table->string('status');
        });
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_admin_dashboard_reports_database_counts_and_favorite_activity(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);
        $admin->forceFill(['is_admin' => true])->save();
        User::create([
            'name' => 'Pengguna Satu',
            'username' => 'satu',
            'password' => 'password',
        ]);
        User::create([
            'name' => 'Pengguna Dua',
            'username' => 'dua',
            'password' => 'password',
        ]);

        DB::table('provinsi')->insert([
            ['id_provinsi' => 1, 'nama_provinsi' => 'Jawa Timur'],
            ['id_provinsi' => 2, 'nama_provinsi' => 'Jawa Tengah'],
        ]);
        DB::table('kota_kabupaten')->insert([
            ['id_daerah' => 1, 'id_provinsi' => 1, 'nama_daerah' => 'Surabaya'],
            ['id_daerah' => 2, 'id_provinsi' => 2, 'nama_daerah' => 'Solo'],
            ['id_daerah' => 3, 'id_provinsi' => 1, 'nama_daerah' => 'Surabaya'],
        ]);
        DB::table('kategori')->insert([
            ['id_kategori' => 1, 'nama_kategori' => 'Makanan'],
        ]);
        DB::table('kuliner')->insert([
            ['id_kuliner' => 1, 'id_kategori' => 1, 'id_daerah' => 1, 'nama_kuliner' => 'Rawon'],
            ['id_kuliner' => 2, 'id_kategori' => 1, 'id_daerah' => 2, 'nama_kuliner' => 'Gudeg'],
        ]);
        DB::table('resep')->insert([
            ['id_resep' => 1, 'id_kuliner' => 1],
        ]);
        DB::table('ulasan')->insert([
            ['id_ulasan' => 1, 'id_kuliner' => 1, 'nama_pengguna' => 'Ayu', 'rating' => 5],
            ['id_ulasan' => 2, 'id_kuliner' => 2, 'nama_pengguna' => 'Bima', 'rating' => 4],
        ]);
        DB::table('chefs')->insert([
            ['id' => 1, 'name' => 'Chef Jawa'],
        ]);
        DB::table('class_payments')->insert([
            ['id' => 1, 'status' => 'pending_review'],
            ['id' => 2, 'status' => 'paid'],
        ]);
        DB::table('favorit')->insert([
            [
                'id_favorit' => 1,
                'user_id' => 2,
                'id_kuliner' => 1,
                'created_at' => '2026-11-15 10:00:00',
                'updated_at' => '2026-11-15 10:00:00',
            ],
            [
                'id_favorit' => 2,
                'user_id' => 2,
                'id_kuliner' => 1,
                'created_at' => '2026-12-01 10:00:00',
                'updated_at' => '2026-12-01 10:00:00',
            ],
            [
                'id_favorit' => 3,
                'user_id' => 3,
                'id_kuliner' => 1,
                'created_at' => '2026-12-02 10:00:00',
                'updated_at' => '2026-12-02 10:00:00',
            ],
            [
                'id_favorit' => 4,
                'user_id' => 3,
                'id_kuliner' => 2,
                'created_at' => '2026-12-03 10:00:00',
                'updated_at' => '2026-12-03 10:00:00',
            ],
        ]);

        $response = $this->getJson('/api/admin/dashboard', [
            'Authorization' => 'Bearer '.$admin->createToken('dashboard-test')->plainTextToken,
        ])->assertOk()
            ->assertJsonPath('data.stats.culinary', 2)
            ->assertJsonPath('data.stats.regions', 2)
            ->assertJsonPath('data.stats.recipes', 1)
            ->assertJsonPath('data.stats.users', 2)
            ->assertJsonPath('data.stats.places', 0)
            ->assertJsonPath('data.stats.favorites', 4)
            ->assertJsonPath('data.section_counts.kategoris', 1)
            ->assertJsonPath('data.section_counts.daerahs', 3)
            ->assertJsonPath('data.section_counts.ulasans', 2)
            ->assertJsonPath('data.section_counts.chefs', 1)
            ->assertJsonPath('data.section_counts.payments', 1)
            ->assertJsonPath('data.charts.favorites_by_month.series.0.label', 'Rawon')
            ->assertJsonPath('data.charts.favorites_by_month.series.0.data.4', 1)
            ->assertJsonPath('data.charts.favorites_by_month.series.0.data.5', 2)
            ->assertJsonPath('data.charts.favorites_by_region.labels.0', 'Surabaya')
            ->assertJsonPath('data.charts.favorites_by_region.values.0', 3);

        $this->assertSame(
            ['2026-07', '2026-08', '2026-09', '2026-10', '2026-11', '2026-12'],
            $response->json('data.charts.favorites_by_month.labels')
        );
    }

    public function test_dashboard_endpoint_rejects_non_admin_users(): void
    {
        $user = User::create([
            'name' => 'Pengguna',
            'username' => 'pengguna',
            'password' => 'password',
            'is_admin' => false,
        ]);

        $this->getJson('/api/admin/dashboard', [
            'Authorization' => 'Bearer '.$user->createToken('dashboard-test')->plainTextToken,
        ])->assertForbidden();
    }
}
