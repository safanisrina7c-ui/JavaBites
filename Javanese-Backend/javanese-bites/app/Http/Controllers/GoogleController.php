<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect(Request $request)
    {
        $request->session()->put('google_login_flow', 'admin');

        return Socialite::driver('google')->redirect();
    }

    public function redirectUser(Request $request)
    {
        $request->session()->put('google_login_flow', 'user');

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request)
    {
        $flow = $request->session()->pull('google_login_flow', 'admin');
        $googleUser = Socialite::driver('google')->user();
        $email = $this->verifiedGoogleEmail($googleUser);

        if (! $email) {
            return $this->frontendRedirect(
                'Google tidak memberikan alamat email terverifikasi.',
                $flow
            );
        }

        if ($flow === 'user') {
            return $this->loginUserWithGoogle($googleUser, $email);
        }

        return $this->loginAdminWithGoogle($email);
    }

    public function exchange(Request $request)
    {
        return $this->exchangeCode(
            $request,
            'google-admin-login:',
            'Login admin berhasil.'
        );
    }

    public function exchangeUser(Request $request)
    {
        return $this->exchangeCode(
            $request,
            'google-user-login:',
            'Login pengguna dengan Google berhasil.'
        );
    }

    private function loginAdminWithGoogle(string $email)
    {
        $user = User::where('email', $email)->first();

        if (! $user || ! $user->is_admin) {
            return $this->frontendRedirect(
                'Akun Google ini belum memiliki akses admin.'
            );
        }

        return $this->issueLoginCode(
            $user,
            'javanese-bites-admin-google',
            'google-admin-login:',
            'admin-login.html'
        );
    }

    private function loginUserWithGoogle($googleUser, string $email)
    {
        $name = trim((string) $googleUser->getName());

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name !== '' ? $name : Str::before($email, '@'),
                'password' => Str::random(64),
            ]
        );

        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        return $this->issueLoginCode(
            $user,
            'javanese-bites-user-google',
            'google-user-login:',
            'login.html'
        );
    }

    private function verifiedGoogleEmail($googleUser): ?string
    {
        $raw = $googleUser->getRaw();
        $isVerified = $raw['email_verified'] ?? $raw['verified_email'] ?? false;
        $email = trim((string) $googleUser->getEmail());

        if (
            ! filter_var($isVerified, FILTER_VALIDATE_BOOLEAN) ||
            $email === '' ||
            ! filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            return null;
        }

        return strtolower($email);
    }

    private function issueLoginCode(
        User $user,
        string $tokenName,
        string $cachePrefix,
        string $frontendPage
    ) {
        $code = Str::random(64);

        Cache::put(
            $cachePrefix . hash('sha256', $code),
            [
                'token' => $user->createToken($tokenName)->plainTextToken,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ],
            now()->addMinute()
        );

        return redirect()->away(
            rtrim(config('app.frontend_url'), '/') .
            '/' . $frontendPage . '?oauth_code=' . urlencode($code)
        );
    }

    private function exchangeCode(
        Request $request,
        string $cachePrefix,
        string $successMessage
    ) {
        $validated = $request->validate([
            'code' => ['required', 'string', 'size:64'],
        ]);

        $result = Cache::pull(
            $cachePrefix . hash('sha256', $validated['code'])
        );

        if (! $result) {
            return response()->json([
                'success' => false,
                'message' => 'Tautan login Google tidak valid atau sudah kedaluwarsa.',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => $successMessage,
            'data' => $result,
        ]);
    }

    private function frontendRedirect(string $message, string $flow = 'admin')
    {
        $frontendPage = $flow === 'user' ? 'login.html' : 'admin-login.html';

        return redirect()->away(
            rtrim(config('app.frontend_url'), '/') .
            '/' . $frontendPage . '?oauth_error=' . urlencode($message)
        );
    }
}
