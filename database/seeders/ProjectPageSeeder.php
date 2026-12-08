<?php

namespace Database\Seeders;

use App\Models\ProjectsPage;
use Illuminate\Database\Seeder;

class ProjectPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (ProjectsPage::query()->exists()) {
            return;
        }

        ProjectsPage::query()->create(ProjectsPage::defaults());
    }
}
