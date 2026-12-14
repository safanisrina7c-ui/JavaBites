<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('username', 50)->nullable()->unique();
            $table->string('email')->nullable()->change();
        });

        DB::table('users')
            ->select(['id', 'name', 'email'])
            ->whereNull('username')
            ->orderBy('id')
            ->chunkById(100, function ($users): void {
                foreach ($users as $user) {
                    $base = Str::slug(Str::before((string) $user->email, '@'));

                    if ($base === '') {
                        $base = Str::slug((string) $user->name);
                    }

                    if ($base === '') {
                        $base = 'user-' . $user->id;
                    }

                    $base = substr($base, 0, 50);
                    $username = $base;
                    $suffix = 1;

                    while (DB::table('users')->where('username', $username)->exists()) {
                        $suffix++;
                        $suffixText = '-' . $suffix;
                        $username = substr($base, 0, 50 - strlen($suffixText)) . $suffixText;
                    }

                    DB::table('users')
                        ->where('id', $user->id)
                        ->update(['username' => $username]);
                }
            });
    }

    public function down(): void
    {
        if (DB::table('users')->whereNull('email')->exists()) {
            throw new \RuntimeException(
                'Cannot make user emails required while accounts without email exist.'
            );
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique('users_username_unique');
            $table->dropColumn('username');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->string('email')->nullable(false)->change();
        });
    }
};
