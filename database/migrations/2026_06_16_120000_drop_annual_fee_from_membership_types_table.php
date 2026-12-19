<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Membership-type pricing is no longer surfaced anywhere (public Apply
     * form, public Membership page, or Admin → Membership Types), so the
     * column is dropped to keep the schema honest.
     */
    public function up(): void
    {
        Schema::table('membership_types', function (Blueprint $table) {
            if (Schema::hasColumn('membership_types', 'annual_fee')) {
                $table->dropColumn('annual_fee');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('membership_types', function (Blueprint $table) {
            if (! Schema::hasColumn('membership_types', 'annual_fee')) {
                $table->decimal('annual_fee', 10, 2)->nullable()->after('description');
            }
        });
    }
};
