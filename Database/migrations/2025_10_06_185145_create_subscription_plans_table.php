<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('duration_days');
            $table->integer('sessions_per_week')->nullable();
            $table->integer('total_sessions')->nullable();
            $table->integer('guest_sessions')->default(0);
            $table->json('guest_days')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('notify_before_end')->default(3);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};