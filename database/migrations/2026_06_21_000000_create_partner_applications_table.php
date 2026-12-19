<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('partner_applications', function (Blueprint $table) {
            $table->id();

            // Applicant / organisation details
            $table->string('organization_name');
            $table->string('contact_name');
            $table->string('email')->index();
            $table->string('phone')->nullable();
            $table->string('website_url')->nullable();
            $table->string('tier_of_interest')->nullable(); // platinum|gold|silver|bronze|partner (free-text safe)
            $table->text('message')->nullable();

            // Workflow
            $table->enum('status', ['PENDING', 'REVIEWING', 'APPROVED', 'REJECTED'])->default('PENDING');
            $table->string('ip_address', 45)->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamp('reviewed_at')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_applications');
    }
};
