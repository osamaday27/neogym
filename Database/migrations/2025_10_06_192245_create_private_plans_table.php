<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gym_private_plans', function (Blueprint $table) {
            $table->id();

            // 🔹 كود تلقائي للخطة
            $table->string('code', 20)->unique()->nullable();

            // 🔹 اسم الخطة
            $table->string('name', 150);

            // 🔹 المدرب المرتبط بالخطة (اختياري)
            $table->foreignId('trainer_id')->nullable()->constrained('gym_trainers')->nullOnDelete();

            // 🔹 عدد الأيام و الجلسات
            $table->integer('duration_days')->default(30);
            $table->integer('total_sessions')->default(0);
            $table->integer('session_duration')->nullable()->comment('مدة الجلسة بالدقائق');

            // 🔹 الأسعار
            $table->decimal('price_per_session', 10, 2)->default(0);
            $table->decimal('total_price', 10, 2)->default(0);

            // 🔹 التنبيه قبل الانتهاء بالأيام
            $table->integer('notify_before_end')->default(3);

            // 🔹 الحالة
            $table->enum('status', ['active', 'inactive'])->default('active');

            // 🔹 وصف إضافي
            $table->text('description')->nullable();

            // 🔹 المستخدم الذي أنشأ الخطة
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gym_private_plans');
    }
};