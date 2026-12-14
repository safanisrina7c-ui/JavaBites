<?php

namespace Database\Seeders;

use App\Models\AdminLogin;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class AdminLoginSeeder extends Seeder
{
    public function run(): void
    {
        $username = config('admin.username');
        $password = config('admin.password');

        if (
            ! is_string($username) ||
            trim($username) === '' ||
            ! is_string($password) ||
            $password === ''
        ) {
            throw new InvalidArgumentException(
                'Set ADMIN_USERNAME and ADMIN_PASSWORD before running AdminLoginSeeder.'
            );
        }

        DB::transaction(function () use ($username, $password): void {
            $login = AdminLogin::where('username', $username)->first();

            if ($login) {
                $user = $login->user;
                $user->forceFill(['is_admin' => true])->save();
            } else {
                $email = 'admin-'.substr(hash('sha256', strtolower($username)), 0, 32).
                    '@admin.invalid';
                $user = User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => 'Javanese Bites Admin',
                        'password' => Str::random(64),
                    ]
                );
                $user->forceFill(['is_admin' => true])->save();

                $login = new AdminLogin;
                $login->user()->associate($user);
            }

            $login->username = $username;
            $login->password = $password;
            $login->save();
        });
    }
}
