<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The members.status column was created as an ENUM limited to
     * ['pending','approved','rejected','suspended'] (2026_01_07 create migration).
     * The MemberStatus enum, however, also defines 'cancelled' and 'inactive',
     * and MemberService::cancelApplication() writes 'cancelled' to an approved
     * member. On MySQL/SQLite the narrow ENUM/CHECK constraint rejected that
     * value, silently breaking the cancel-an-approved-member flow.
     *
     * A prior migration (2026_02_15_161458) intended to widen this but left the
     * ALTER as a comment, so it never ran. Convert to a plain string column —
     * value validity is enforced at the application layer by the MemberStatus
     * enum — which is portable across SQLite and MySQL and drops the constraint.
     */
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('status', 32)->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected', 'suspended'])
                ->default('pending')
                ->change();
        });
    }
};
