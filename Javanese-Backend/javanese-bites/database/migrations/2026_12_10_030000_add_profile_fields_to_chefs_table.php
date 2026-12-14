<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chefs', function (Blueprint $table): void {
            $table->text('description')->nullable();
            $table->text('featured_dishes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('chefs', function (Blueprint $table): void {
            $table->dropColumn(['description', 'featured_dishes']);
        });
    }
};
