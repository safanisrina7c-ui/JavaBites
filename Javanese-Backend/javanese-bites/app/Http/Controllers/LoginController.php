<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan form login admin.
     */
    public function showLoginForm()
    {
        return view('auth.login'); // Sesuaikan dengan letak view form login kamu
    }

    /**
     * Memproses autentikasi login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Cek email dan password ke database
        if (Auth::attempt($credentials)) {
            
            // Verifikasi apakah user adalah admin (berdasarkan id_user == 1)
            if ($request->user()->id_user != 1) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun ini belum memiliki akses admin.',
                ])->onlyInput('email');
            }

            // Regenerasi sesi untuk keamanan
            $request->session()->regenerate();

            // Arahkan ke dashboard admin
            return redirect()->route('dashboard');
        }

        // Jika email atau password salah
        return back()->withErrors([
            'email' => 'Email atau kata sandi yang kamu masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Proses logout admin.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}