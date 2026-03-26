<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('gym_coupon_usages', function (Blueprint $table) {
            if (!Schema::hasColumn('gym_coupon_usages', 'transaction_id')) {
                $table->unsignedBigInteger('transaction_id')->nullable()->after('member_id');
                $table->foreign('transaction_id')->references('id')->on('gym_sales_transactions')->onDelete('cascade');
            }
        });
    }

    public function down()
    {
        Schema::table('gym_coupon_usages', function (Blueprint $table) {
            if (Schema::hasColumn('gym_coupon_usages', 'transaction_id')) {
                $table->dropForeign(['transaction_id']);
                $table->dropColumn('transaction_id');
            }
        });
    }
};