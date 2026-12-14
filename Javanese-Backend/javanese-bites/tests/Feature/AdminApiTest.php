<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('personal_access_tokens');
        Schema::dropIfExists('admin_logins');
        Schema::dropIfExists('provinsi');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('username', 50)->nullable()->unique();
            $table->string('email')->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('is_admin')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('admin_logins', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('username', 50)->unique();
            $table->string('password');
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
    }

    public function test_admin_token_can_manage_provinces_through_json_api(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);
        $admin->forceFill(['is_admin' => true])->save();
        $admin->adminLogin()->create([
            'username' => 'test-admin',
            'password' => 'secure-test-password',
        ]);

        $login = $this->postJson('/api/admin/login', [
            'username' => 'test-admin',
            'password' => 'secure-test-password',
        ])->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('admin_logins', [
            'user_id' => $admin->id,
            'username' => 'test-admin',
        ]);
        $this->assertNotSame(
            'secure-test-password',
            $admin->adminLogin->password
        );
        $this->assertTrue(
            Hash::check(
                'secure-test-password',
                $admin->adminLogin->password
            )
        );
        $this->postJson('/api/admin/login', [
            'username' => 'test-admin',
            'password' => 'incorrect-password',
        ])->assertUnauthorized();

        $headers = [
            'Authorization' => 'Bearer '.$login->json('data.token'),
        ];

        $created = $this->postJson('/api/admin/provinsis', [
            'nama_provinsi' => 'Jawa Tengah',
        ], $headers)->assertCreated()
            ->assertJsonPath('data.nama_provinsi', 'Jawa Tengah');

        $id = $created->json('data.id_provinsi');

        $this->getJson('/api/admin/provinsis', $headers)
            ->assertOk()
            ->assertJsonPath('data.0.id_provinsi', $id);

        $this->putJson("/api/admin/provinsis/{$id}", [
            'nama_provinsi' => 'Jawa Timur',
        ], $headers)->assertOk()
            ->assertJsonPath('data.nama_provinsi', 'Jawa Timur');

        $this->deleteJson("/api/admin/provinsis/{$id}", [], $headers)
            ->assertOk()
            ->assertJsonPath('message', 'Provinsi berhasil dihapus.');

        $this->postJson('/api/login', [
            'username' => 'test-admin',
            'password' => 'secure-test-password',
        ])->assertUnauthorized();
    }

    public function test_regular_user_token_cannot_access_admin_api(): void
    {
        $user = User::create([
            'name' => 'Pengguna',
            'username' => 'pengguna',
            'email' => 'user@example.test',
            'password' => 'password',
        ]);

        $login = $this->postJson('/api/login', [
            'username' => $user->username,
            'password' => 'password',
        ])->assertOk();

        $this->getJson('/api/admin/provinsis', [
            'Authorization' => 'Bearer '.$login->json('data.token'),
        ])->assertForbidden();
    }

    public function test_admin_api_requires_authentication(): void
    {
        $this->getJson('/api/admin/provinsis')
            ->assertUnauthorized();
    }

    public function test_registration_returns_a_user_token_for_frontend_authentication(): void
    {
        $registration = $this->postJson('/api/register', [
            'name' => 'Pengguna Baru',
            'username' => 'pengguna_baru',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertCreated()
            ->assertJsonPath('data.user.username', 'pengguna_baru')
            ->assertJsonPath('data.user.email', null);

        $this->getJson('/api/user', [
            'Authorization' => 'Bearer '.$registration->json('data.token'),
        ])->assertOk()
            ->assertJsonPath('data.name', 'Pengguna Baru')
            ->assertJsonPath('data.username', 'pengguna_baru')
            ->assertJsonPath('data.is_admin', false);
    }

    public function test_user_can_log_in_with_a_case_insensitive_username(): void
    {
        User::create([
            'name' => 'Pengguna',
            'username' => 'pengguna',
            'password' => 'password123',
        ]);

        $this->postJson('/api/login', [
            'username' => 'PENGGUNA',
            'password' => 'password123',
        ])->assertOk()
            ->assertJsonPath('data.user.username', 'pengguna');
    }
}
