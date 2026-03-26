<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('private_sessions', function (Blueprint $table) {
            $table->id();

            // 🔗 العلاقات
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('trainer_id');
            $table->unsignedBigInteger('subscription_id')->nullable(); // اشتراك العضو الحالي

            // 📅 تفاصيل الجلسة
            $table->date('session_date'); // تاريخ الجلسة
            $table->time('start_time'); // وقت البداية
            $table->time('end_time'); // وقت النهاية
            $table->integer('duration_minutes'); // مدة الجلسة بالدقائق

            // 💰 بيانات مالية للجلسة (اختياري)
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('trainer_share', 10, 2)->nullable(); // نسبة المدرب
            // 💵 بيانات الدفع
            $table->enum('payment_status', ['unpaid', 'partial', 'paid'])->default('unpaid');
            $table->enum('payment_method', ['cash', 'card', 'wallet', 'bank_transfer'])->nullable();
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('remaining_amount', 10, 2)->default(0);

            // ⚠️ جزاءات أو خصومات
            $table->decimal('penalty_amount', 10, 2)->default(0);
            $table->string('penalty_reason')->nullable();

            // 💰 تسوية نهائية
            $table->decimal('final_amount', 10, 2)->nullable();
            $table->boolean('trainer_paid')->default(false); // هل تم دفع نسبة المدرب؟
            // ⚙️ الحالة
            $table
                ->enum('status', [
                    'scheduled', // تم الحجز
                    'completed', // تمت الجلسة
                    'canceled', // تم الإلغاء
                    'missed', // لم يحضر العضو
                ])
                ->default('scheduled');

            // 🧾 ملاحظات
            $table->text('notes')->nullable();

            $table->timestamps();

            // 🧩 العلاقات الخارجية
            $table->foreign('member_id')->references('id')->on('members')->cascadeOnDelete();
            $table->foreign('trainer_id')->references('id')->on('gym_trainers')->cascadeOnDelete();
            $table->foreign('subscription_id')->references('id')->on('subscription_plans')->nullOnDelete();

            // ⚡ فهارس الأداء
            $table->index(['session_date', 'trainer_id', 'member_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('private_sessions');
    }
};