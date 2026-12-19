<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add cancellation related fields if they don't exist
        Schema::table('members', function (Blueprint $table) {
            if (! Schema::hasColumn('members', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable();
            }
            if (! Schema::hasColumn('members', 'cancellation_reason')) {
                $table->text('cancellation_reason')->nullable();
            }
        });

        // Note: The status column uses a string type (not ENUM) in SQLite
        // The Member model handles validation of valid status values
        // For MySQL/PostgreSQL, you may want to use ENUM type with:
        // DB::statement("ALTER TABLE members MODIFY COLUMN status ENUM('pending', 'approved', 'rejected', 'suspended', 'cancel_requested', 'cancelled', 'inactive') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            if (Schema::hasColumn('members', 'cancelled_at')) {
                $table->dropColumn('cancelled_at');
            }
            if (Schema::hasColumn('members', 'cancellation_reason')) {
                $table->dropColumn('cancellation_reason');
            }
        });
    }
};
