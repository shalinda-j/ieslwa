<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add indexes to frequently queried columns for performance optimization.
     */
    public function up(): void
    {
        // Members table indexes
        Schema::table('members', function (Blueprint $table) {
            $table->index('status');
            $table->index('email');
            $table->index('membership_number');
            $table->index('membership_type_id');
            $table->index('created_at');
        });

        // Member applications indexes
        Schema::table('member_applications', function (Blueprint $table) {
            $table->index('status');
            $table->index('applicant_email');
        });

        // Events indexes
        Schema::table('events', function (Blueprint $table) {
            $table->index('status');
            $table->index('slug');
            $table->index('category_id');
            $table->index('start_date');
        });

        // News indexes
        Schema::table('news', function (Blueprint $table) {
            $table->index('status');
            $table->index('slug');
            $table->index('category_id');
            $table->index('published_at');
        });

        // Contact submissions indexes
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->index('status');
            $table->index('created_at');
        });

        // Gallery albums indexes
        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->index('is_active');
            $table->index('order');
        });

        // Carousels indexes
        Schema::table('carousels', function (Blueprint $table) {
            $table->index('is_active');
            $table->index('order');
        });

        // Security logs indexes
        Schema::table('security_logs', function (Blueprint $table) {
            $table->index('event_type');
            $table->index('user_id');
            $table->index('created_at');
        });

        // Users indexes
        Schema::table('users', function (Blueprint $table) {
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['email']);
            $table->dropIndex(['membership_number']);
            $table->dropIndex(['membership_type_id']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('member_applications', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['applicant_email']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['slug']);
            $table->dropIndex(['category_id']);
            $table->dropIndex(['start_date']);
        });

        Schema::table('news', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['slug']);
            $table->dropIndex(['category_id']);
            $table->dropIndex(['published_at']);
        });

        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('gallery_albums', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['order']);
        });

        Schema::table('carousels', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['order']);
        });

        Schema::table('security_logs', function (Blueprint $table) {
            $table->dropIndex(['event_type']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });
    }
};
