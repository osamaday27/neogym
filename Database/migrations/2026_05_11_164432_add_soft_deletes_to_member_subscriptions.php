<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // تأكد أن الاسم هنا هو member_subscriptions وليس subscription_plans
        Schema::table('member_subscriptions', function (Blueprint $table) {
            if (!Schema::hasColumn('member_subscriptions', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('member_subscriptions', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};