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
        Schema::create('member_applications', function (Blueprint $table) {
            $table->id();
            $table->string('applicant_name');
            $table->string('applicant_email');
            $table->string('applicant_phone');
            $table->enum('status', [
                'PENDING_EMAIL_VERIFICATION',
                'PENDING_SECRETARY_APPROVAL',
                'APPROVED',
                'REJECTED',
                'CANCELLED',
            ])->default('PENDING_EMAIL_VERIFICATION');

            // Verification
            $table->string('email_verification_token')->nullable();
            $table->timestamp('email_verified_at')->nullable();

            // Application Details (Storing additional info as JSON or columns based on need)
            $table->string('membership_type')->nullable(); // Storing the requested type
            $table->text('qualifications')->nullable();
            $table->text('experience')->nullable();
            // Approval
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_notes')->nullable();

            // Cancellation
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users'); // If cancelled by admin
            $table->text('cancellation_reason')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_applications');
    }
};
