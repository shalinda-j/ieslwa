<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite uses string already. MySQL prod has a real ENUM. Use raw SQL
        // for MySQL because Doctrine DBAL might not be installed. On SQLite the
        // raw statement is harmless and gets ignored.
        $driver = DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE members MODIFY COLUMN status VARCHAR(32) NOT NULL DEFAULT 'pending'");
        }
        // SQLite already stores it as TEXT — nothing to do.

        // Ensure cancelled_by exists on members (cancelled_at + cancellation_reason
        // were added earlier; cancelled_by was missed).
        Schema::table('members', function (Blueprint $table) {
            if (!Schema::hasColumn('members', 'cancelled_by')) {
                $table->foreignId('cancelled_by')->nullable()->after('approved_by');
            }
        });
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            // Revert to the original enum. Drop rows with values outside it first if any.
            DB::statement("UPDATE members SET status = 'inactive' WHERE status IN ('cancelled', 'cancel_requested')");
            DB::statement("ALTER TABLE members MODIFY COLUMN status ENUM('pending','approved','rejected','suspended','inactive') NOT NULL DEFAULT 'pending'");
        }

        Schema::table('members', function (Blueprint $table) {
            if (Schema::hasColumn('members', 'cancelled_by')) {
                $table->dropColumn('cancelled_by');
            }
        });
    }
};
