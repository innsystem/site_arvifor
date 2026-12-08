<?php

namespace Database\Seeders;

use App\Models\HomePage;
use Illuminate\Database\Seeder;

class HomePageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (HomePage::query()->exists()) {
            return;
        }

        HomePage::query()->create(HomePage::defaults());
    }
}
