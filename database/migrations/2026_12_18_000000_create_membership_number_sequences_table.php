<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('membership_number_sequences')) {
            Schema::create('membership_number_sequences', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100)->unique();
                $table->unsignedBigInteger('last_number')->default(999);
                $table->timestamps();
            });
        }

        $highestExisting = DB::table('members')
            ->where('membership_number', 'like', 'IESLWA%')
            ->pluck('membership_number')
            ->reduce(function (int $highest, string $membershipNumber): int {
                return preg_match('/^IESLWA(\d+)$/', $membershipNumber, $matches)
                    ? max($highest, (int) $matches[1])
                    : $highest;
            }, 999);

        DB::table('membership_number_sequences')->insertOrIgnore([
            'name' => 'member',
            'last_number' => $highestExisting,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_number_sequences');
    }
};
