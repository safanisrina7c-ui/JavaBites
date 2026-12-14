<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();
            $table->string('order_id')->unique()->after('user_id');
            $table->string('user_name')->after('order_id');
            $table->text('address')->after('user_name');
            $table->string('phone')->after('address');
            $table->string('menu_or_package')->after('phone');
            $table->date('booking_date')->nullable()->after('menu_or_package');
            $table->unsignedInteger('quantity')->default(1)->after('booking_date');
            $table->unsignedBigInteger('gross_amount')->after('quantity');
            $table->string('payment_method')->nullable()->after('gross_amount');
            $table->string('payment_status')->default('pending')->after('payment_method');
            $table->string('snap_token')->nullable()->after('payment_status');
            $table->timestamp('paid_at')->nullable()->after('snap_token');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'user_id',
                'order_id',
                'user_name',
                'address',
                'phone',
                'menu_or_package',
                'booking_date',
                'quantity',
                'gross_amount',
                'payment_method',
                'payment_status',
                'snap_token',
                'paid_at',
            ]);
        });
    }
};