<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. إنشاء الجدول أولاً بدون القيود المعقدة
        Schema::create('gym_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // ننشئ العمود فقط أولاً ونتأكد أنه Unsigned Big Integer ليتوافق مع id المدرب
            $table->unsignedBigInteger('trainer_id')->nullable(); 
            
            $table->string('room')->nullable();
            $table->integer('capacity')->default(0);
            $table->string('weekday')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 2. إضافة علاقة الربط (Foreign Key) 
        // نضعها داخل شرط للتأكد من وجود جدول المدربين أولاً لتجنب الـ Error 150
        if (Schema::hasTable('trainers')) {
            Schema::table('gym_classes', function (Blueprint $table) {
                $table->foreign('trainer_id')
                      ->references('id')
                      ->on('trainers')
                      ->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        // عند الحذف، نحذف العلاقة أولاً ثم الجدول
        Schema::table('gym_classes', function (Blueprint $table) {
            $table->dropForeign(['trainer_id']);
        });
        Schema::dropIfExists('gym_classes');
    }
};
