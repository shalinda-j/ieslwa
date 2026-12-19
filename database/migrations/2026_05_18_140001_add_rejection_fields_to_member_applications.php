<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('member_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('member_applications', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('approval_notes');
            }
        });

        // Widen the status enum on MySQL so lowercase values used by new controller
        // logic (rejected/cancelled) coexist with legacy uppercase values.
        $driver = DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE member_applications MODIFY COLUMN status VARCHAR(48) NOT NULL DEFAULT 'PENDING_EMAIL_VERIFICATION'");
        }
    }

    public function down(): void
    {
        Schema::table('member_applications', function (Blueprint $table) {
            if (Schema::hasColumn('member_applications', 'rejection_reason')) {
                $table->dropColumn('rejection_reason');
            }
        });

        $driver = DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE member_applications MODIFY COLUMN status ENUM('PENDING_EMAIL_VERIFICATION','PENDING_SECRETARY_APPROVAL','APPROVED','REJECTED','CANCELLED') NOT NULL DEFAULT 'PENDING_EMAIL_VERIFICATION'");
        }
    }
};
