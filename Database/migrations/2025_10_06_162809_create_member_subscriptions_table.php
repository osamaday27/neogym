<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            
            // 🔗 العلاقات
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('plan_id');
            $table->unsignedBigInteger('trainer_id')->nullable(); // لو الخطة خاصة بمدرب معين

            // 📅 التفاصيل الأساسية
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('remaining_sessions')->default(0);

            // 💰 المالية
            $table->decimal('price', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('remaining_amount', 10, 2)->default(0);
            $table->enum('payment_status', ['paid', 'partial', 'unpaid'])->default('unpaid');
            $table->enum('payment_method', ['cash', 'card', 'bank_transfer', 'wallet'])->nullable();

            // ⚙️ الحالات والإعدادات
            $table->enum('status', ['active', 'expired', 'paused'])->default('active');
            $table->boolean('auto_renew')->default(false);
            $table->boolean('notification_sent')->default(false);

            // 🧾 ملاحظات
            $table->text('notes')->nullable();

            $table->timestamps();

            // 🧩 المفاتيح
            $table->foreign('member_id')->references('id')->on('members')->cascadeOnDelete();
            $table->foreign('plan_id')->references('id')->on('subscription_plans')->restrictOnDelete();
            $table->foreign('trainer_id')->references('id')->on('gym_trainers')->nullOnDelete();

            $table->index(['member_id', 'plan_id', 'status']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('subscription_plans');
    }
};