<?php

namespace Database\Seeders;

use App\Models\ServicesPage;
use Illuminate\Database\Seeder;

class ServicesPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (ServicesPage::query()->exists()) {
            return;
        }

        ServicesPage::query()->create(ServicesPage::defaults());
    }
}
