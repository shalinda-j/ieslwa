<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ip_blocklist', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->index();
            $table->string('reason', 100);
            $table->unsignedSmallInteger('strike_count')->default(1);
            $table->timestamp('blocked_until')->nullable()->index();
            $table->timestamp('first_seen_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();

            $table->unique(['ip_address', 'reason']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ip_blocklist');
    }
};
