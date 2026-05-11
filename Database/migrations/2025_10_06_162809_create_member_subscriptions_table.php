<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 1. إنشاء الجدول والأعمدة أولاً
        Schema::create('member_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('plan_id'); // العمود موجود كنوع بيانات فقط
            $table->unsignedBigInteger('trainer_id')->nullable(); 

            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('total', 10, 2);
            $table->enum('status', ['active', 'expired', 'paused'])->default('active');
            $table->timestamps();
        });

        // 2. محاولة إضافة الربط بعد التأكد من وجود الجداول الأخرى
        // هذا يمنع انهيار الـ Migrate إذا كان الترتيب مختلفاً
        Schema::table('member_subscriptions', function (Blueprint $table) {
            if (Schema::hasTable('members')) {
                $table->foreign('member_id')->references('id')->on('members')->cascadeOnDelete();
            }
            if (Schema::hasTable('plans')) {
                $table->foreign('plan_id')->references('id')->on('plans')->restrictOnDelete();
            }
            if (Schema::hasTable('trainers')) {
                $table->foreign('trainer_id')->references('id')->on('trainers')->nullOnDelete();
            }
        });
    }

    public function down(): void {
        Schema::dropIfExists('member_subscriptions');
    }
};
