<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Adds a top-of-hierarchy `principal` tier to sponsors.tier.
 *
 * New display order: principal > platinum > gold > silver > bronze > partner.
 * Existing rows are untouched (only the allowed set grows), so production data
 * (Platinum / Silver / Partner sponsors) keeps its tier exactly as-is.
 *
 * MySQL (prod) keeps a strict ENUM; SQLite (local + in-memory test DB) is
 * relaxed to a plain VARCHAR because its enum is enforced via a CHECK
 * constraint that cannot be widened in place — request validation still
 * restricts the accepted values on every write.
 */
return new class extends Migration
{
    private array $newValues = ['principal', 'platinum', 'gold', 'silver', 'bronze', 'partner'];

    private array $oldValues = ['platinum', 'gold', 'silver', 'bronze', 'partner'];

    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $list = "'".implode("','", $this->newValues)."'";
            DB::statement("ALTER TABLE sponsors MODIFY COLUMN tier ENUM($list) NOT NULL DEFAULT 'partner'");

            return;
        }

        // SQLite / others: drop the restrictive CHECK by widening to a string.
        Schema::table('sponsors', function (Blueprint $table) {
            $table->string('tier', 20)->default('partner')->change();
        });
    }

    public function down(): void
    {
        // Demote any principal sponsors so the narrower enum stays valid.
        DB::table('sponsors')->where('tier', 'principal')->update(['tier' => 'platinum']);

        $driver = Schema::getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $list = "'".implode("','", $this->oldValues)."'";
            DB::statement("ALTER TABLE sponsors MODIFY COLUMN tier ENUM($list) NOT NULL DEFAULT 'partner'");

            return;
        }

        Schema::table('sponsors', function (Blueprint $table) {
            $table->string('tier', 20)->default('partner')->change();
        });
    }
};
