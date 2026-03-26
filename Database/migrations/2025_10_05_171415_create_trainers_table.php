<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('gym_trainers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('كود المدرب مثل TR-0001');
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->date('birthdate')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('specialization')->nullable()->comment('التخصص الرئيسي مثل كارديو، مقاومة');
            $table->json('certifications')->nullable()->comment('الشهادات التدريبية بصيغة JSON');
            $table->integer('experience_years')->default(0)->comment('سنوات الخبرة');
            $table->text('bio')->nullable()->comment('نبذة عن المدرب');
            $table->decimal('salary', 10, 2)->default(0)->comment('الراتب الشهري الأساسي');
            $table->decimal('commission_rate', 5, 2)->default(0)->comment('نسبة العمولة %');
            $table->enum('status', ['active', 'inactive', 'vacation'])->default('active');
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('photo')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gym_trainers');
    }
};