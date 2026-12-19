<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('newsletters')) {
            return;
        }

        Schema::create('newsletters', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->unsignedInteger('file_size')->nullable()->comment('size in KB');
            $table->unsignedSmallInteger('year')->index();
            $table->unsignedTinyInteger('month')->nullable();
            $table->date('published_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'year']);
            $table->index(['year', 'published_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletters');
    }
};
