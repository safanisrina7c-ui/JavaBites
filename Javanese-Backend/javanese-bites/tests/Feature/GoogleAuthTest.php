<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Mockery;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.frontend_url' => 'http://127.0.0.1:5501/Javanese-Frontend',
            'cache.default' => 'array',
        ]);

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

    public function test_google_user_login_creates_an_account_and_exchanges_a_one_time_code(): void
    {
        $this->mockGoogleUser(GoogleUser::fake([
            'name' => 'Google Pengguna',
            'email' => 'google@example.test',
            'email_verified' => true,
        ]));

        $redirect = $this->withSession([
            'google_login_flow' => 'user',
        ])->get('/auth/google/callback');

        $redirect->assertRedirect();
        $location = $redirect->headers->get('Location');
        $this->assertStringStartsWith(
            'http://127.0.0.1:5501/Javanese-Frontend/login.html?',
            $location
        );

        parse_str(parse_url($location, PHP_URL_QUERY), $query);
        $this->assertArrayHasKey('oauth_code', $query);

        $this->assertDatabaseHas('users', [
            'name' => 'Google Pengguna',
            'email' => 'google@example.test',
            'is_admin' => false,
        ]);
        $user = User::where('email', 'google@example.test')->firstOrFail();
        $this->assertNotNull($user->email_verified_at);

        $exchange = $this->postJson('/api/google/exchange', [
            'code' => $query['oauth_code'],
        ])->assertOk()
            ->assertJsonPath('data.user.email', 'google@example.test');

        $headers = [
            'Authorization' => 'Bearer ' . $exchange->json('data.token'),
        ];

        $this->getJson('/api/user', $headers)
            ->assertOk()
            ->assertJsonPath('data.email', 'google@example.test');

        $this->postJson('/api/google/exchange', [
            'code' => $query['oauth_code'],
        ])->assertUnauthorized();
    }

    public function test_user_google_start_route_marks_the_oauth_flow_as_user(): void
    {
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('redirect')
            ->once()
            ->andReturn(redirect('https://accounts.google.test/authorize'));

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);

        $this->get('/auth/google/user')
            ->assertRedirect('https://accounts.google.test/authorize')
            ->assertSessionHas('google_login_flow', 'user');
    }

    public function test_google_user_login_rejects_an_unverified_email(): void
    {
        $this->mockGoogleUser(GoogleUser::fake([
            'email' => 'unverified@example.test',
            'email_verified' => false,
        ]));

        $response = $this->withSession([
            'google_login_flow' => 'user',
        ])->get('/auth/google/callback');

        $response->assertRedirect();
        $this->assertStringStartsWith(
            'http://127.0.0.1:5501/Javanese-Frontend/login.html?oauth_error=',
            $response->headers->get('Location')
        );
        $this->assertDatabaseMissing('users', [
            'email' => 'unverified@example.test',
        ]);
    }

    public function test_google_admin_login_still_returns_to_the_admin_frontend(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);
        $admin->forceFill(['is_admin' => true])->save();
        $this->mockGoogleUser(GoogleUser::fake([
            'email' => 'admin@example.test',
            'email_verified' => true,
        ]));

        $response = $this->withSession([
            'google_login_flow' => 'admin',
        ])->get('/auth/google/callback');

        $response->assertRedirect();
        $this->assertStringStartsWith(
            'http://127.0.0.1:5501/Javanese-Frontend/admin-login.html?',
            $response->headers->get('Location')
        );
        $this->assertSame(1, $admin->tokens()->count());
    }

    private function mockGoogleUser(GoogleUser $googleUser): void
    {
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($googleUser);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);
    }
}
