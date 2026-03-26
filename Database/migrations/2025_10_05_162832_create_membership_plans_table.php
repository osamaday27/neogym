<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->json('name'); // translatable: {"ar":"شهري","en":"Monthly"}
            $table->unsignedInteger('duration_days'); // مدة الخطة بالأيام
            $table->decimal('price',10,2);
            $table->json('description')->nullable(); // وصف متعدد اللغات
            $table->enum('status', ['active','inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('subscription_plans');
    }
};