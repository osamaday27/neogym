<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL-only FK repair; SQLite (tests) cannot alter foreign keys.
        if (DB::getDriverName() !== "mysql") {
            return;
        }

        Schema::table('gym_classes', function (Blueprint $table) {
            // التحقق من وجود المفتاح الأجنبي قبل محاولة حذفه
            $foreignKeys = DB::select(
                DB::raw("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                         WHERE TABLE_NAME = 'gym_classes' 
                         AND COLUMN_NAME = 'trainer_id' 
                         AND CONSTRAINT_NAME = 'gym_classes_trainer_id_foreign' 
                         AND TABLE_SCHEMA = '" . DB::getDatabaseName() . "'")
            );

            if (!empty($foreignKeys)) {
                $table->dropForeign('gym_classes_trainer_id_foreign');
            }

            // الآن ننشئ الربط الجديد بجدول gym_trainers
            if (Schema::hasTable('gym_trainers')) {
                $table->foreign('trainer_id')
                    ->references('id')
                    ->on('gym_trainers')
                    ->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() !== "mysql") {
            return;
        }

        Schema::table('gym_classes', function (Blueprint $table) {
            // عند التراجع، نحذف الربط الجديد ونعيد القديم (اختياري)
            $table->dropForeign(['trainer_id']);
        });
    }
};
