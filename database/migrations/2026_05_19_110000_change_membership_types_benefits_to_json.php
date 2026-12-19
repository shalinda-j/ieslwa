<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Convert membership_types.benefits from free-text to a JSON list so it
     * can be cast to array and rendered as a structured tier benefit list.
     */
    public function up(): void
    {
        // Snapshot existing values (legacy comma-separated text).
        $existing = DB::table('membership_types')->select('id', 'benefits')->get();

        Schema::table('membership_types', function (Blueprint $table) {
            $table->json('benefits_json')->nullable()->after('benefits');
        });

        foreach ($existing as $row) {
            $raw = trim((string) ($row->benefits ?? ''));
            if ($raw === '') {
                $list = [];
            } else {
                // Old seeder used comma-delimited strings; split + trim + drop blanks.
                $list = array_values(array_filter(array_map('trim', preg_split('/[,\n]+/', $raw) ?: []), fn ($s) => $s !== ''));
            }
            DB::table('membership_types')->where('id', $row->id)->update(['benefits_json' => json_encode($list)]);
        }

        Schema::table('membership_types', function (Blueprint $table) {
            $table->dropColumn('benefits');
        });

        Schema::table('membership_types', function (Blueprint $table) {
            $table->renameColumn('benefits_json', 'benefits');
        });
    }

    public function down(): void
    {
        // Reverting from JSON back to text drops structure; we keep it simple.
        Schema::table('membership_types', function (Blueprint $table) {
            $table->text('benefits_text')->nullable()->after('benefits');
        });

        $rows = DB::table('membership_types')->select('id', 'benefits')->get();
        foreach ($rows as $row) {
            $arr = json_decode((string) $row->benefits, true) ?: [];
            DB::table('membership_types')->where('id', $row->id)->update([
                'benefits_text' => is_array($arr) ? implode(', ', $arr) : (string) $row->benefits,
            ]);
        }

        Schema::table('membership_types', function (Blueprint $table) {
            $table->dropColumn('benefits');
        });

        Schema::table('membership_types', function (Blueprint $table) {
            $table->renameColumn('benefits_text', 'benefits');
        });
    }
};
