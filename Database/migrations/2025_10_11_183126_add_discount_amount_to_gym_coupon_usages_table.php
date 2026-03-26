<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('gym_coupon_usages', function (Blueprint $table) {
            if (!Schema::hasColumn('gym_coupon_usages', 'discount_amount')) {
                $table->decimal('discount_amount', 10, 2)->default(0)->after('transaction_id');
            }
        });
    }

    public function down()
    {
        Schema::table('gym_coupon_usages', function (Blueprint $table) {
            if (Schema::hasColumn('gym_coupon_usages', 'discount_amount')) {
                $table->dropColumn('discount_amount');
            }
        });
    }
};