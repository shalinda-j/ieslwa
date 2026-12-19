<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('history_items', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['timeline', 'value_card'])->default('timeline');
            $table->string('year_label', 50)->nullable();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->string('icon', 100)->default('fa-star');
            $table->string('icon_color', 30)->default('brand');
            $table->string('image_path', 255)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('history_items');
    }
};
