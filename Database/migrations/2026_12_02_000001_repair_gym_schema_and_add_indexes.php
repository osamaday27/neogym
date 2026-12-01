<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * IronDesk schema repair:
 *  - adds the financial / lifecycle columns that MemberSubscription writes but the
 *    original migration never created (every sale failed with "unknown column");
 *  - repoints member_subscriptions FKs to the real tables (subscription_plans, gym_trainers);
 *  - drops the bogus gym_sales_transactions.subscription_id -> subscription_plans FK;
 *  - adds the title/category columns PermissionTableSeeder writes;
 *  - adds indexes on hot WHERE / JOIN / ORDER BY columns.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->addMissingColumns('member_subscriptions', [
            'price' => fn (Blueprint $t) => $t->decimal('price', 10, 2)->default(0),
            'discount' => fn (Blueprint $t) => $t->decimal('discount', 10, 2)->default(0),
            'paid_amount' => fn (Blueprint $t) => $t->decimal('paid_amount', 10, 2)->default(0),
            'remaining_amount' => fn (Blueprint $t) => $t->decimal('remaining_amount', 10, 2)->default(0),
            'payment_status' => fn (Blueprint $t) => $t->string('payment_status', 20)->default('unpaid'),
            'payment_method' => fn (Blueprint $t) => $t->string('payment_method', 20)->default('cash'),
            'remaining_sessions' => fn (Blueprint $t) => $t->integer('remaining_sessions')->nullable(),
            'auto_renew' => fn (Blueprint $t) => $t->boolean('auto_renew')->default(false),
            'notification_sent' => fn (Blueprint $t) => $t->boolean('notification_sent')->default(false),
            'frozen_at' => fn (Blueprint $t) => $t->date('frozen_at')->nullable(),
            'notes' => fn (Blueprint $t) => $t->text('notes')->nullable(),
            'user_id' => fn (Blueprint $t) => $t->unsignedBigInteger('user_id')->nullable(),
        ]);

        $this->addMissingColumns('permissions', [
            'title' => fn (Blueprint $t) => $t->json('title')->nullable(),
            'category' => fn (Blueprint $t) => $t->json('category')->nullable(),
        ]);

        if (DB::getDriverName() === 'mysql') {
            $this->repairForeignKeys();
        }

        $this->addIndexes([
            'members' => [['phone'], ['status'], ['card_number'], ['created_at']],
            'member_subscriptions' => [['member_id', 'status', 'end_date'], ['status', 'end_date'], ['created_at']],
            'attendances' => [['member_id', 'checkin_at'], ['checkin_at']],
            'gym_sales_transactions' => [['subscription_id'], ['created_at'], ['payment_status']],
            'gym_payments' => [['transaction_id'], ['created_at']],
            'payments' => [['date'], ['member_id']],
            'gym_expenses' => [['expense_date'], ['category']],
            'gym_coupon_usages' => [['coupon_id', 'member_id']],
            'gym_trainers' => [['status']],
            'subscription_plans' => [['status']],
        ]);
    }

    public function down(): void
    {
        // Index / column additions are non-destructive and intentionally kept on rollback
        // to avoid dropping financial data captured after this migration ran.
    }

    private function addMissingColumns(string $table, array $columns): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        foreach ($columns as $name => $definition) {
            if (! Schema::hasColumn($table, $name)) {
                Schema::table($table, fn (Blueprint $t) => $definition($t));
            }
        }
    }

    private function repairForeignKeys(): void
    {
        $this->dropForeignIfExists('member_subscriptions', 'member_subscriptions_plan_id_foreign');
        $this->dropForeignIfExists('member_subscriptions', 'member_subscriptions_trainer_id_foreign');
        $this->dropForeignIfExists('gym_sales_transactions', 'gym_sales_transactions_subscription_id_foreign');

        // Only re-add constraints when existing rows already satisfy them.
        $orphanPlans = DB::table('member_subscriptions')
            ->whereNotIn('plan_id', DB::table('subscription_plans')->select('id'))
            ->exists();
        if (! $orphanPlans) {
            Schema::table('member_subscriptions', fn (Blueprint $t) => $t->foreign('plan_id')->references('id')->on('subscription_plans')->restrictOnDelete());
        }

        $orphanTrainers = DB::table('member_subscriptions')
            ->whereNotNull('trainer_id')
            ->whereNotIn('trainer_id', DB::table('gym_trainers')->select('id'))
            ->exists();
        if (! $orphanTrainers) {
            Schema::table('member_subscriptions', fn (Blueprint $t) => $t->foreign('trainer_id')->references('id')->on('gym_trainers')->nullOnDelete());
        }
    }

    private function dropForeignIfExists(string $table, string $name): void
    {
        $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $name)
            ->where('CONSTRAINT_TYPE', 'FOREIGN KEY')
            ->exists();

        if ($exists) {
            Schema::table($table, fn (Blueprint $t) => $t->dropForeign($name));
        }
    }

    private function addIndexes(array $map): void
    {
        foreach ($map as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            foreach ($indexes as $columns) {
                if (array_diff($columns, Schema::getColumnListing($table))) {
                    continue;
                }
                $name = $table.'_'.implode('_', $columns).'_index';
                if (! $this->indexExists($table, $name)) {
                    Schema::table($table, fn (Blueprint $t) => $t->index($columns, $name));
                }
            }
        }
    }

    private function indexExists(string $table, string $name): bool
    {
        if (DB::getDriverName() === 'mysql') {
            return DB::table('information_schema.STATISTICS')
                ->where('TABLE_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', $table)
                ->where('INDEX_NAME', $name)
                ->exists();
        }

        if (DB::getDriverName() === 'sqlite') {
            return collect(DB::select("PRAGMA index_list('{$table}')"))->contains('name', $name);
        }

        return false;
    }
};
