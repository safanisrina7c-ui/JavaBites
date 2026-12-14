<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('class_payments', function (Blueprint $table) {
            $table->string('midtrans_order_id', 50)
                ->nullable()
                ->unique();

            $table->string('snap_token', 255)
                ->nullable();

            $table->string('snap_redirect_url', 500)
                ->nullable();

            $table->string('transaction_status', 50)
                ->nullable();

            $table->string('payment_type', 50)
                ->nullable();

            $table->timestamp('paid_at')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('class_payments', function (Blueprint $table) {
            $table->dropUnique(['midtrans_order_id']);

            $table->dropColumn([
                'midtrans_order_id',
                'snap_token',
                'snap_redirect_url',
                'transaction_status',
                'payment_type',
                'paid_at',
            ]);
        });
    }
};
