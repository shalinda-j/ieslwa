<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Sponsors section redesign.
 *
 *  1. Adds a nullable `description` column (used mainly by the Principal tier).
 *  2. Replaces the `partner` tier with `general` (final hierarchy:
 *     principal > platinum > gold > silver > bronze > general). Existing
 *     `partner` rows are migrated to `general` so no data is lost.
 *
 * MySQL (prod) keeps a strict ENUM; SQLite (local + in-memory tests) stores
 * `tier` as a plain VARCHAR (relaxed by an earlier migration), so it only needs
 * the data update — request validation still restricts accepted values.
 */
return new class extends Migration
{
    private array $finalEnum = ['principal', 'platinum', 'gold', 'silver', 'bronze', 'general'];

    private array $transitionalEnum = ['principal', 'platinum', 'gold', 'silver', 'bronze', 'partner', 'general'];

    private array $oldEnum = ['principal', 'platinum', 'gold', 'silver', 'bronze', 'partner'];

    public function up(): void
    {
        if (! Schema::hasColumn('sponsors', 'description')) {
            Schema::table('sponsors', function (Blueprint $table) {
                $table->text('description')->nullable()->after('website_url');
            });
        }

        $driver = Schema::getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            // Widen the enum to hold both `partner` and `general` so the data
            // update is valid, migrate the rows, then narrow to the final set.
            DB::statement($this->enumStatement($this->transitionalEnum, 'general'));
            DB::table('sponsors')->where('tier', 'partner')->update(['tier' => 'general']);
            DB::statement($this->enumStatement($this->finalEnum, 'general'));

            return;
        }

        // SQLite / others: tier is a VARCHAR — just migrate the data.
        DB::table('sponsors')->where('tier', 'partner')->update(['tier' => 'general']);
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement($this->enumStatement($this->transitionalEnum, 'partner'));
            DB::table('sponsors')->where('tier', 'general')->update(['tier' => 'partner']);
            DB::statement($this->enumStatement($this->oldEnum, 'partner'));
        } else {
            DB::table('sponsors')->where('tier', 'general')->update(['tier' => 'partner']);
        }

        if (Schema::hasColumn('sponsors', 'description')) {
            Schema::table('sponsors', function (Blueprint $table) {
                $table->dropColumn('description');
            });
        }
    }

    private function enumStatement(array $values, string $default): string
    {
        $list = "'".implode("','", $values)."'";

        return "ALTER TABLE sponsors MODIFY COLUMN tier ENUM($list) NOT NULL DEFAULT '$default'";
    }
};
