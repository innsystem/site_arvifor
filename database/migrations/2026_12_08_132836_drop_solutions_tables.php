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
        Schema::dropIfExists('solutions');
        Schema::dropIfExists('solutions_pages');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('solutions_pages', function (Blueprint $table) {
            $table->id();
            $table->string('closing');
            $table->string('quote_button_label');
            $table->string('whatsapp_button_label');
            $table->timestamps();
        });

        Schema::create('solutions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('seo_title');
            $table->text('seo_description')->nullable();
            $table->string('image');
            $table->string('image_alt');
            $table->unsignedInteger('image_width')->nullable();
            $table->unsignedInteger('image_height')->nullable();
            $table->text('intro');
            $table->text('audience');
            $table->boolean('lists_services')->default(false);
            $table->json('items')->nullable();
            $table->string('link_label');
            $table->timestamps();
        });
    }
};
