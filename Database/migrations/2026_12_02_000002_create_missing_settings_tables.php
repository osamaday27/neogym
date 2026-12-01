<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** currencies / nationalities models had no migration; create them only where absent. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['currencies_settings', 'nationalities_settings'] as $name) {
            if (Schema::hasTable($name)) {
                continue;
            }
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->json('name');
                $table->boolean('default')->default(false);
                $table->unsignedBigInteger('id_country')->nullable()->index();
                $table->unsignedTinyInteger('status')->default(1);
                $table->unsignedBigInteger('account_id')->nullable()->index();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        // Intentionally non-destructive: these tables may pre-date this migration.
    }
};
