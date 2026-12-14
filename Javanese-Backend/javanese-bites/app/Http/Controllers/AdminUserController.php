<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminUserController extends Controller
{
    /**
     * Menampilkan daftar pengguna biasa.
     * Akun admin tidak ditampilkan di halaman ini.
     */
    public function index(Request $request): View|\Illuminate\Http\JsonResponse
    {
        $users = User::query()
            ->where('is_admin', false)
            ->orderBy('name')
            ->paginate(20);

        if ($request->expectsJson()) {
            return response()->json(['data' => $users]);
        }

        return view('users.index', [
            'users' => $users,
        ]);
    }

    /**
     * Mengubah hak akses pengguna.
     */
    public function updateRole(
        Request $request,
        User $user
    ): RedirectResponse|\Illuminate\Http\JsonResponse {
        $validated = $request->validate([
            'is_admin' => ['required', 'boolean'],
        ]);

        $makeAdmin = filter_var(
            $validated['is_admin'],
            FILTER_VALIDATE_BOOLEAN
        );

        // Admin yang sedang login tidak boleh menurunkan
        // hak akses akunnya sendiri.
        if ($request->user()->is($user) && ! $makeAdmin) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akun admin yang sedang digunakan tidak dapat menurunkan rolenya sendiri.',
                ], 422);
            }

            return back()->withErrors([
                'role' => 'Akun admin yang sedang digunakan tidak dapat menurunkan rolenya sendiri.',
            ]);
        }

        $updated = DB::transaction(function () use (
            $user,
            $makeAdmin
        ): bool {
            $admins = User::query()
                ->where('is_admin', true)
                ->lockForUpdate()
                ->get();

            // Pastikan minimal satu admin tetap tersedia.
            if (
                ! $makeAdmin &&
                $user->is_admin &&
                $admins->count() <= 1
            ) {
                return false;
            }

            $user->is_admin = $makeAdmin;
            $user->save();

            return true;
        });

        if (! $updated) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Setidaknya satu akun admin harus tetap aktif.',
                ], 422);
            }

            return back()->withErrors([
                'role' => 'Setidaknya satu akun admin harus tetap aktif.',
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Hak akses pengguna berhasil diperbarui.',
                'data' => $user->fresh(),
            ]);
        }

        return back()->with(
            'success',
            'Hak akses pengguna berhasil diperbarui.'
        );
    }
}
