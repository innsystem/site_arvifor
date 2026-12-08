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
        Schema::dropIfExists('home_pages');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('home_pages', function (Blueprint $table) {
            $table->id();
            $table->string('seo_title');
            $table->text('seo_description')->nullable();
            $table->json('section_order');
            $table->json('sections');
            $table->timestamps();
        });
    }
};
