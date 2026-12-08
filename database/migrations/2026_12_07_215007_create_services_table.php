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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('seo_title');
            $table->text('seo_description')->nullable();
            $table->string('image');
            $table->string('image_alt');
            $table->string('caption');
            $table->string('summary');
            $table->text('body');
            $table->string('icon');
            $table->string('status', 20);
            $table->unsignedSmallInteger('image_width')->default(1290);
            $table->unsignedSmallInteger('image_height')->default(860);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
