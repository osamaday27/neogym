<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::create('gym_coupon_usages', function (Blueprint $table) {
        $table->id();
        $table->foreignId('coupon_id')->constrained('gym_coupons')->cascadeOnDelete();
        $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
        $table->timestamp('applied_at')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gym_coupon_usages');
    }
};