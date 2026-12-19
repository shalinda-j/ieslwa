<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->boolean('show_in_announcements')->default(false)->after('is_featured');
            $table->date('announcement_start_date')->nullable()->after('show_in_announcements');
            $table->date('announcement_end_date')->nullable()->after('announcement_start_date');
            $table->index(['show_in_announcements', 'announcement_start_date', 'announcement_end_date'], 'events_announcement_window_idx');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex('events_announcement_window_idx');
            $table->dropColumn(['show_in_announcements', 'announcement_start_date', 'announcement_end_date']);
        });
    }
};
