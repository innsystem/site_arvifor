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
        Schema::create('projects_pages', function (Blueprint $table) {
            $table->id();
            $table->string('seo_title');
            $table->text('seo_description')->nullable();
            $table->string('hero_kicker');
            $table->string('hero_title');
            $table->text('hero_lead');
            $table->boolean('show_reference_notice')->default(true);
            $table->string('reference_notice')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects_pages');
    }
};
