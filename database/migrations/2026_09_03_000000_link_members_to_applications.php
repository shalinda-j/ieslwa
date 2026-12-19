<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $applicationWithMultipleMembers = DB::table('member_applications as applications')
            ->join('members', DB::raw('LOWER(members.email)'), '=', DB::raw('LOWER(applications.applicant_email)'))
            ->where('applications.status', 'APPROVED')
            ->groupBy('applications.id', 'applications.applicant_email')
            ->havingRaw('COUNT(members.id) > 1')
            ->select('applications.id', 'applications.applicant_email')
            ->first();

        $memberWithMultipleApplications = DB::table('members')
            ->join('member_applications as applications', DB::raw('LOWER(applications.applicant_email)'), '=', DB::raw('LOWER(members.email)'))
            ->where('applications.status', 'APPROVED')
            ->groupBy('members.id', 'members.email')
            ->havingRaw('COUNT(applications.id) > 1')
            ->select('members.id', 'members.email')
            ->first();

        if ($applicationWithMultipleMembers || $memberWithMultipleApplications) {
            $detail = $applicationWithMultipleMembers
                ? "application {$applicationWithMultipleMembers->id} ({$applicationWithMultipleMembers->applicant_email}) matches multiple members"
                : "member {$memberWithMultipleApplications->id} ({$memberWithMultipleApplications->email}) matches multiple approved applications";

            throw new RuntimeException(
                "Cannot enforce one member per application: {$detail}. Resolve the duplicate mapping manually; this migration will not delete data."
            );
        }

        Schema::table('members', function (Blueprint $table) {
            $table->unsignedBigInteger('member_application_id')->nullable()->after('id');
        });

        DB::table('member_applications')
            ->where('status', 'APPROVED')
            ->orderBy('id')
            ->each(function ($application): void {
                $member = DB::table('members')
                    ->whereRaw('LOWER(email) = ?', [strtolower($application->applicant_email)])
                    ->first();

                if ($member) {
                    DB::table('members')
                        ->where('id', $member->id)
                        ->update(['member_application_id' => $application->id]);
                }
            });

        Schema::table('members', function (Blueprint $table) {
            $table->unique('member_application_id', 'members_application_unique');
            $table->foreign('member_application_id', 'members_application_foreign')
                ->references('id')
                ->on('member_applications')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        $isSqlite = Schema::getConnection()->getDriverName() === 'sqlite';

        Schema::table('members', function (Blueprint $table) use ($isSqlite) {
            if ($isSqlite) {
                // SQLite's table-rebuild implementation requires columns.
                $table->dropForeign(['member_application_id']);
            } else {
                // MySQL must receive the custom name used in up().
                $table->dropForeign('members_application_foreign');
            }

            $table->dropUnique('members_application_unique');
            $table->dropColumn('member_application_id');
        });
    }
};
