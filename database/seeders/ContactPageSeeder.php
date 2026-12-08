<?php

namespace Database\Seeders;

use App\Models\ContactPage;
use Illuminate\Database\Seeder;

class ContactPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (ContactPage::query()->exists()) {
            return;
        }

        ContactPage::query()->create(ContactPage::defaults());
    }
}
