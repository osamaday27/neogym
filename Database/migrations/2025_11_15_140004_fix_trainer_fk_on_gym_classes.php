<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gym_classes', function (Blueprint $table) {
            // احذف الـ FK القديم اللي راكب على جدول trainers
            $table->dropForeign('gym_classes_trainer_id_foreign');

            // أعد إنشاء الـ FK بشكل صحيح على جدول gym_trainers
            $table->foreign('trainer_id')
                ->references('id')
                ->on('gym_trainers')
                ->onDelete('restrict'); // أو cascade / set null حسب ما تحب
        });
    }

    public function down(): void
    {
        Schema::table('gym_classes', function (Blueprint $table) {
            // نرجع للوضع القديم (لو حبيت ترول باك)
            $table->dropForeign('gym_classes_trainer_id_foreign');

            $table->foreign('trainer_id')
                ->references('id')
                ->on('trainers')
                ->onDelete('restrict');
        });
    }
};
