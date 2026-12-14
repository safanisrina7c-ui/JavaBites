<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminProfileController extends Controller
{
    public function edit(Request $request): View|\Illuminate\Http\JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['data' => $request->user()]);
        }

        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = $request->user();
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['required_with:password', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
        $validated = $request->validate($rules);

        if (
            ! empty($validated['password']) &&
            ! Hash::check($validated['current_password'], $user->password)
        ) {
            if ($request->expectsJson()) {
                throw ValidationException::withMessages([
                    'current_password' => 'Kata sandi saat ini tidak sesuai.',
                ]);
            }

            throw ValidationException::withMessages([
                'current_password' => 'Kata sandi saat ini tidak sesuai.',
            ]);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }
        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pengaturan akun berhasil diperbarui.',
                'data' => $user->fresh(),
            ]);
        }

        return back()->with('success', 'Pengaturan akun berhasil diperbarui.');
    }
}
