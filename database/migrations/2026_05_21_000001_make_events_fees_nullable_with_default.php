<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->decimal('registration_fee', 10, 2)->nullable()->default(0)->change();
            $table->decimal('member_fee', 10, 2)->nullable()->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->decimal('registration_fee', 10, 2)->default(0)->change();
            $table->decimal('member_fee', 10, 2)->default(0)->change();
        });
    }
};
