<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SiteSettingSeeder::class,
            HomePageSeeder::class,
            AboutPageSeeder::class,
            ServicesPageSeeder::class,
            ServiceSeeder::class,
            ProjectPageSeeder::class,
            ContactPageSeeder::class,
        ]);

        $developer = User::query()->find(User::PROTECTED_ID) ?? new User;

        $developer->id = User::PROTECTED_ID;
        $developer->forceFill([
            'name' => 'developer',
            'email' => 'contato@innsystem.com.br',
            'password' => '123456',
            'email_verified_at' => now(),
        ])->save();
    }
}
