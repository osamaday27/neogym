<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('gym_trainer_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trainer_id')->constrained('gym_trainers')->cascadeOnDelete();
            $table->string('month', 7)->comment('مثلاً: 2025-10');
            $table->integer('total_sessions')->default(0)->comment('إجمالي عدد الحصص المنفذة');
            $table->integer('total_clients')->default(0)->comment('إجمالي عدد العملاء الذين تم تدريبهم');
            $table->decimal('total_income', 10, 2)->default(0);
            $table->decimal('commission_value', 10, 2)->default(0)->comment('قيمة العمولة الشهرية');
            $table->text('notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gym_trainer_commissions');
    }
};