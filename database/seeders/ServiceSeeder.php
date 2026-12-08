<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Service::query()->exists()) {
            return;
        }

        foreach (Service::defaultRecords() as $attributes) {
            Service::query()->create($attributes);
        }
    }
}
