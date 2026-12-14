<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SupportMessageApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('balasan_pesan_bantuans');
        Schema::dropIfExists('pesan_bantuans');
        Schema::dropIfExists('personal_access_tokens');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('username')->nullable();
            $table->string('email')->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('is_admin')->default(false);
            $table->rememberToken();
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

        Schema::create('pesan_bantuans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama')->nullable();
            $table->string('email')->nullable();
            $table->string('kategori')->nullable();
            $table->string('subjek')->nullable();
            $table->text('pesan')->nullable();
            $table->string('status')->default('baru');
            $table->timestamps();
        });

        Schema::create('balasan_pesan_bantuans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pesan_bantuan_id')
                ->constrained('pesan_bantuans')->cascadeOnDelete();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->text('pesan');
            $table->timestamps();
        });
    }

    public function test_user_message_is_saved_and_admin_reply_is_saved(): void
    {
        $user = User::create([
            'name' => 'Pengguna',
            'email' => 'pengguna@example.test',
            'password' => 'password',
        ]);

        $messageResponse = $this->postJson('/api/support-messages', [
            'nama' => 'Pengguna',
            'email' => 'pengguna@example.test',
            'kategori' => 'akun',
            'subjek' => 'Tidak dapat login',
            'pesan' => 'Saya mengalami kendala saat masuk.',
        ], $this->authHeaders($user))->assertCreated();

        $messageId = $messageResponse->json('data.id');

        $this->assertDatabaseHas('pesan_bantuans', [
            'id' => $messageId,
            'user_id' => $user->id,
            'subjek' => 'Tidak dapat login',
            'status' => 'baru',
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);
        $admin->forceFill(['is_admin' => true])->save();
        $this->assertTrue($admin->fresh()->is_admin);
        Auth::forgetGuards();
        $adminHeaders = $this->authHeaders($admin);

        $this->getJson('/api/user', $adminHeaders)
            ->assertOk()
            ->assertJsonPath('data.id', $admin->id);

        $this->postJson(
            "/api/admin/support-messages/{$messageId}/replies",
            ['pesan' => 'Silakan gunakan fitur lupa kata sandi.'],
            $adminHeaders
        )->assertCreated();

        $this->assertDatabaseHas('balasan_pesan_bantuans', [
            'pesan_bantuan_id' => $messageId,
            'admin_id' => $admin->id,
            'pesan' => 'Silakan gunakan fitur lupa kata sandi.',
        ]);

        $this->assertDatabaseHas('pesan_bantuans', [
            'id' => $messageId,
            'status' => 'dibalas',
        ]);
    }

    private function authHeaders(User $user): array
    {
        return [
            'Authorization' => 'Bearer ' .
                $user->createToken('test-token')->plainTextToken,
        ];
    }
}
