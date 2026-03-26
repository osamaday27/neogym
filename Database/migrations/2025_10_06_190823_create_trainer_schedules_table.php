<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('gym_trainer_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trainer_id')->constrained('gym_trainers')->cascadeOnDelete();
            $table->enum('day_of_week', [
                'sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'
            ]);
            $table->time('start_time');
            $table->time('end_time');
            $table->string('class_type')->nullable()->comment('نوع الحصة مثل Cardio أو Zumba');
            $table->integer('max_clients')->default(10);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gym_trainer_schedules');
    }
};