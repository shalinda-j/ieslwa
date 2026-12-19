<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add composite indexes for common query patterns.
     */
    public function up(): void
    {
        // Skip index creation for SQLite (testing environment)
        // SQLite doesn't support named indexes in the same way as MySQL
        if (config('database.default') === 'sqlite') {
            return;
        }

        // Helper: safely add index using Laravel Schema builder
        $addIndex = function (string $table, array $columns, string $indexName) {
            Schema::table($table, function (Blueprint $blueprint) use ($columns, $indexName) {
                // Check if index already exists
                $sm = Schema::getConnection()->getDoctrineSchemaManager();
                $indexes = $sm->listTableIndexes($table);

                if (! isset($indexes[$indexName])) {
                    $blueprint->index($columns, $indexName);
                }
            });
        };

        $addIndex('members', ['status', 'membership_type_id'], 'members_status_type_idx');
        $addIndex('members', ['status', 'created_at'], 'members_status_created_idx');

        $addIndex('events', ['status', 'start_date'], 'events_status_date_idx');
        $addIndex('events', ['status', 'is_featured'], 'events_status_featured_idx');
        $addIndex('events', ['created_by'], 'events_created_by_idx');

        $addIndex('news', ['status', 'published_at'], 'news_status_published_idx');

        $addIndex('event_registrations', ['event_id', 'attendance_status'], 'event_registrations_event_status_idx');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Skip for SQLite
        if (config('database.default') === 'sqlite') {
            return;
        }

        Schema::table('members', function (Blueprint $table) {
            $table->dropIndex('members_status_type_idx');
            $table->dropIndex('members_status_created_idx');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex('events_status_date_idx');
            $table->dropIndex('events_status_featured_idx');
            $table->dropIndex('events_created_by_idx');
        });

        Schema::table('news', function (Blueprint $table) {
            $table->dropIndex('news_status_published_idx');
        });

        Schema::table('event_registrations', function (Blueprint $table) {
            $table->dropIndex('event_registrations_event_status_idx');
        });
    }
};
