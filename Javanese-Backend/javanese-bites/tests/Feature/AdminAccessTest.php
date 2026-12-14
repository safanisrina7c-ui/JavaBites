<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('personal_access_tokens');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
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
    }

    public function test_admin_can_change_profile_through_json_api(): void
    {
        $admin = $this->createUser('admin@example.test', true);
        $headers = $this->authHeaders($admin);

        $this->putJson('/api/admin/profile', [
            'name' => 'Admin Baru',
            'email' => 'admin-baru@example.test',
            'current_password' => 'password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ], $headers)->assertOk()
            ->assertJsonPath('data.name', 'Admin Baru');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'email' => 'admin-baru@example.test',
        ]);
        $this->assertTrue(Hash::check(
            'new-password-123',
            $admin->fresh()->password
        ));
    }

    public function test_admin_can_promote_a_user_but_cannot_remove_own_admin_access(): void
    {
        $admin = $this->createUser('admin@example.test', true);
        $user = $this->createUser('user@example.test');
        $headers = $this->authHeaders($admin);

        $this->putJson("/api/admin/users/{$user->id}/role", [
            'is_admin' => true,
        ], $headers)->assertOk()
            ->assertJsonPath('data.is_admin', true);

        $this->putJson("/api/admin/users/{$admin->id}/role", [
            'is_admin' => false,
        ], $headers)->assertUnprocessable();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'is_admin' => true,
        ]);
    }

    private function createUser(string $email, bool $isAdmin = false): User
    {
        $user = User::create([
            'name' => $isAdmin ? 'Admin' : 'Pengguna',
            'email' => $email,
            'password' => 'password',
        ]);

        if ($isAdmin) {
            $user->forceFill(['is_admin' => true])->save();
        }

        return $user;
    }

    private function authHeaders(User $user): array
    {
        return [
            'Authorization' => 'Bearer ' .
                $user->createToken('test-token')->plainTextToken,
        ];
    }
}
