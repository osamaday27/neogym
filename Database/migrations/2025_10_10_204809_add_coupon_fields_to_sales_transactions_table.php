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
    Schema::table('gym_sales_transactions', function (Blueprint $table) {
        $table->string('coupon_code')->nullable()->after('discount_value');
        $table->decimal('coupon_discount', 10, 2)->default(0)->after('coupon_code');
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('gym_sales_transactions', function (Blueprint $table) {
            //
        });
    }
};