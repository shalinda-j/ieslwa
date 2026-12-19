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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('site_logo')->nullable()->after('value');
            $table->string('site_favicon')->nullable();
            $table->string('primary_color')->default('#6366f1');
            $table->string('secondary_color')->default('#d97706');
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->text('contact_address')->nullable();
            $table->string('social_facebook')->nullable();
            $table->string('social_twitter')->nullable();
            $table->string('social_linkedin')->nullable();
            $table->string('social_instagram')->nullable();
            $table->string('social_youtube')->nullable();
            $table->text('google_maps_embed')->nullable();
            $table->text('footer_text')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'site_logo', 'site_favicon', 'primary_color', 'secondary_color',
                'contact_email', 'contact_phone', 'contact_address',
                'social_facebook', 'social_twitter', 'social_linkedin',
                'social_instagram', 'social_youtube', 'google_maps_embed', 'footer_text',
            ]);
        });
    }
};
