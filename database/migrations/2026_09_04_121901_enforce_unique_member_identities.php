<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicateUsersExist = DB::table('members')
            ->whereNotNull('user_id')
            ->select('user_id')
            ->groupBy('user_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        $duplicateEmailsExist = DB::table('members')
            ->whereNotNull('email')
            ->selectRaw('LOWER(email) AS normalized_email')
            ->groupByRaw('LOWER(email)')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicateUsersExist || $duplicateEmailsExist) {
            throw new RuntimeException(
                'Duplicate member identities exist; this migration will not delete or merge data. Resolve them through an audited process before retrying.'
            );
        }

        Schema::table('members', function (Blueprint $table) {
            $table->unique('user_id', 'members_user_id_unique');
            $table->unique('email', 'members_email_unique');
            $table->string('email_normalized')->virtualAs('LOWER(email)');
            $table->unique('email_normalized', 'members_email_normalized_unique');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropUnique('members_email_normalized_unique');
            $table->dropUnique('members_user_id_unique');
            $table->dropUnique('members_email_unique');
            $table->dropColumn('email_normalized');
        });
    }
};
