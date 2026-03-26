<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gym_expenses', function (Blueprint $table) {
            $table->id();

            // تاريخ المصروف
            $table->date('expense_date');

            // نوع / فئة المصروف
            $table->string('category', 50); // fixed, operational, marketing, equipment, extra

            // عنوان / وصف مختصر للمصروف
            $table->string('title', 190);

            // المبلغ
            $table->decimal('amount', 12, 2);

            // طريقة الدفع: cash, card, bank, online
            $table->string('method', 20)->default('cash');

            // ملاحظات
            $table->text('notes')->nullable();

            // المستخدم الذي أدخل المصروف
            $table->unsignedBigInteger('user_id')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // لو حابب تربط بالمستخدم (نفس أسلوب موديل Payment عندك)
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gym_expenses');
    }
};
