<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Live MariaDB had subscription_plans.name/description as JSON (CHECK json_valid) while the
 * application stores plain strings — every plan create failed. Normalise to VARCHAR/TEXT,
 * unwrapping any existing {"ar":..,"en":..} values.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // Table-level CHECKs can be dropped by name; MariaDB column-level CHECKs vanish on MODIFY.
        DB::table('information_schema.CHECK_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'subscription_plans')
            ->where(fn ($q) => $q->where('CHECK_CLAUSE', 'like', '%`name`%')->orWhere('CHECK_CLAUSE', 'like', '%`description`%'))
            ->get()
            ->reject(fn ($c) => ($c->LEVEL ?? 'Table') === 'Column')
            ->each(fn ($c) => DB::statement("ALTER TABLE `subscription_plans` DROP CONSTRAINT `{$c->CONSTRAINT_NAME}`"));

        DB::statement('ALTER TABLE `subscription_plans` MODIFY `name` VARCHAR(255) NOT NULL, MODIFY `description` TEXT NULL');

        foreach (['name', 'description'] as $column) {
            DB::statement("UPDATE `subscription_plans` SET `{$column}` = COALESCE(
                JSON_UNQUOTE(JSON_EXTRACT(`{$column}`, '$.ar')), JSON_UNQUOTE(JSON_EXTRACT(`{$column}`, '$.en')), `{$column}`)
                WHERE `{$column}` LIKE '{%' AND JSON_VALID(`{$column}`)");
        }
    }

    public function down(): void
    {
        // Non-destructive: keep plain columns.
    }
};
