<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9._-]+$/'],
            'password' => 'required|min:8|confirmed',
        ]);

        $validated['username'] = Str::lower($validated['username']);

        Validator::make(
            ['username' => $validated['username']],
            ['username' => ['unique:users,username']],
            ['username.unique' => 'Username sudah digunakan.']
        )->validate();

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pendaftaran berhasil.',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'username' => $user->username,
                        'email' => $user->email,
                    ],
                    'token' => $user->createToken('javanese-bites-app')->plainTextToken,
                ],
            ], 201);
        }

        return redirect()->route('user.login')
            ->with('success', 'Pendaftaran berhasil! Silakan login.');
    }
}
