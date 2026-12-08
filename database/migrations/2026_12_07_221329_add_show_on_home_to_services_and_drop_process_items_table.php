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
        Schema::table('services', function (Blueprint $table) {
            $table->boolean('show_on_home')->default(true)->after('status');
        });

        Schema::dropIfExists('process_items');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('show_on_home');
        });

        Schema::create('process_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('caption');
            $table->string('image');
            $table->string('image_alt');
            $table->unsignedSmallInteger('image_width')->default(1290);
            $table->unsignedSmallInteger('image_height')->default(860);
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('show_on_home')->default(false);
            $table->timestamps();
        });
    }
};
