<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chefs', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('photo_path')->nullable();
            $table->text('bio');
            $table->text('expertise');
            $table->unsignedSmallInteger('experience_years');
            $table->string('specialization');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('cooking_classes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('chef_id')
                ->constrained('chefs')
                ->restrictOnDelete();

            $table->integer('id_kuliner');
            $table->foreign('id_kuliner')
                ->references('id_kuliner')
                ->on('kuliner')
                ->restrictOnDelete();

            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('class_type', ['public', 'private']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['is_active', 'id_kuliner']);
        });

        Schema::create('class_packages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cooking_class_id')
                ->constrained('cooking_classes')
                ->restrictOnDelete();
            $table->unsignedSmallInteger('meeting_count');
            $table->decimal('price', 12, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['cooking_class_id', 'meeting_count']);
        });

        Schema::create('class_batches', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('class_package_id')
                ->constrained('class_packages')
                ->restrictOnDelete();
            $table->string('name');
            $table->unsignedSmallInteger('capacity');
            $table->date('registration_deadline')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('class_schedules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('class_batch_id')
                ->constrained('class_batches')
                ->restrictOnDelete();
            $table->unsignedSmallInteger('meeting_number');
            $table->dateTime('starts_at');
            $table->string('meeting_url', 2048)->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            $table->unique(['class_batch_id', 'meeting_number']);
            $table->index(['is_available', 'starts_at']);
        });

        Schema::create('class_enrollments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('class_batch_id')
                ->constrained('class_batches')
                ->restrictOnDelete();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->unique(['user_id', 'class_batch_id']);
        });

        Schema::create('class_payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('class_enrollment_id')
                ->unique()
                ->constrained('class_enrollments')
                ->restrictOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('status', 32)->default('pending_payment');
            $table->string('proof_path')->nullable();
            $table->dateTime('payment_due_at');
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_payments');
        Schema::dropIfExists('class_enrollments');
        Schema::dropIfExists('class_schedules');
        Schema::dropIfExists('class_batches');
        Schema::dropIfExists('class_packages');
        Schema::dropIfExists('cooking_classes');
        Schema::dropIfExists('chefs');
    }
};
