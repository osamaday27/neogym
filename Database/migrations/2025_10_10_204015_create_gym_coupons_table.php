<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::create('gym_coupons', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique();
        $table->string('name')->nullable();
        $table->enum('discount_type', ['percentage', 'fixed'])->default('percentage');
        $table->decimal('discount_value', 10, 2)->default(0);
        $table->decimal('min_amount', 10, 2)->nullable();
        $table->integer('usage_limit')->nullable();
        $table->integer('usage_per_user')->default(1);
        $table->integer('used_count')->default(0);
        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();
        $table->enum('status', ['active', 'inactive', 'expired'])->default('active');
        $table->boolean('allow_with_offer')->default(false);
        $table->unsignedBigInteger('plan_id')->nullable();
        $table->unsignedBigInteger('created_by')->nullable();
        $table->timestamps();
        $table->softDeletes();

        $table->foreign('plan_id')->references('id')->on('subscription_plans')->nullOnDelete();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('gym_coupons');
    }
};