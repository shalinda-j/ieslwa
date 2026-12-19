<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->string('submission_hash', 40)->nullable()->after('status');
            $table->string('ip_address', 45)->nullable()->after('submission_hash');
            $table->index(['submission_hash', 'created_at'], 'contact_submissions_hash_created_idx');
            $table->index('ip_address', 'contact_submissions_ip_idx');
        });
    }

    public function down(): void
    {
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->dropIndex('contact_submissions_hash_created_idx');
            $table->dropIndex('contact_submissions_ip_idx');
            $table->dropColumn(['submission_hash', 'ip_address']);
        });
    }
};
