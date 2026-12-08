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
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();
            $table->string('seo_title');
            $table->text('seo_description')->nullable();
            $table->string('hero_kicker');
            $table->string('hero_title');
            $table->string('hero_image');
            $table->string('body_image');
            $table->string('body_image_alt');
            $table->json('paragraphs');
            $table->string('closing');
            $table->string('quote_button_label');
            $table->string('whatsapp_button_label');
            $table->string('fronts_kicker');
            $table->string('fronts_title');
            $table->string('fronts_image');
            $table->string('fronts_image_alt');
            $table->json('fronts_cards');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};
