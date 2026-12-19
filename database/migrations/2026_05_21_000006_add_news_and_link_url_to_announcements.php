<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            if (! Schema::hasColumn('announcements', 'news_id')) {
                $table->foreignId('news_id')
                    ->nullable()
                    ->after('event_id')
                    ->constrained('news')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('announcements', 'link_url')) {
                $table->string('link_url', 500)
                    ->nullable()
                    ->after('news_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            if (Schema::hasColumn('announcements', 'news_id')) {
                $table->dropForeign(['news_id']);
                $table->dropColumn('news_id');
            }
            if (Schema::hasColumn('announcements', 'link_url')) {
                $table->dropColumn('link_url');
            }
        });
    }
};
