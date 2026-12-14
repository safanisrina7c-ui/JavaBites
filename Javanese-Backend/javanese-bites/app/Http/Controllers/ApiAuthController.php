<?php

namespace App\Http\Controllers;

use App\Models\AdminLogin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ApiAuthController extends Controller
{
    // LOGIN PENGGUNA BIASA
    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50',
            'password' => 'required|string',
        ]);

        $username = Str::lower(trim($validated['username']));
        $user = User::where('username', $username)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau password salah.',
            ], 401);
        }

        if ($user->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Akun admin tidak dapat menggunakan login pengguna.',
            ], 403);
        }

        $token = $user->createToken('javanese-bites-app')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'email' => $user->email,
                ],
                'token' => $token,
            ],
        ]);
    }

    // LOGIN ADMIN KHUSUS API
    public function adminLogin(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50',
            'password' => 'required|string',
        ]);

        $username = trim($validated['username']);
        $adminLogin = AdminLogin::where('username', $username)
            ->orWhereRaw('LOWER(username) = ?', [Str::lower($username)])
            ->first();

        if (
            ! $adminLogin ||
            ! Hash::check($validated['password'], $adminLogin->password)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau password salah.',
            ], 401);
        }

        $user = $adminLogin->user;

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Akun user terkait admin tidak ditemukan.',
            ], 404);
        }

        if (! $user->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Akun ini tidak memiliki akses admin.',
            ], 403);
        }

        $token = $user->createToken('javanese-bites-admin')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login admin berhasil.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'admin_id' => $adminLogin->id,
                    'name' => $user->name,
                    'username' => $adminLogin->username,
                    'email' => $user->email,
                ],
                'token' => $token,
            ],
        ]);
    }

    // LOGOUT API
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }

    public function user(Request $request)
    {
        return response()->json([
            'data' => $request->user(),
        ]);
    }
}