<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('processes_pages') && ! Schema::hasTable('projects_pages')) {
            Schema::rename('processes_pages', 'projects_pages');
        }

        if (Schema::hasTable('projects_pages')) {
            DB::table('projects_pages')
                ->where('hero_title', 'Processos')
                ->update([
                    'seo_title' => 'Projetos e aplicações industriais — ARVIFOR',
                    'hero_title' => 'Projetos',
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('projects_pages') && ! Schema::hasTable('processes_pages')) {
            Schema::rename('projects_pages', 'processes_pages');
        }
    }
};
