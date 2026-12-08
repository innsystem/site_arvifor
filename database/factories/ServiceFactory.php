<?php

namespace Database\Factories;

use App\Models\Service;
use App\ServiceStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'sort_order' => fake()->numberBetween(1, 20),
            'seo_title' => Str::title($name).' — ARVIFOR',
            'seo_description' => fake()->sentence(12),
            'image' => 'images/corte-a-laser.jpg',
            'image_alt' => fake()->sentence(6),
            'caption' => fake()->sentence(8),
            'summary' => fake()->sentence(10),
            'body' => fake()->paragraph(3),
            'icon' => 'bi-tools',
            'status' => ServiceStatus::Published,
            'show_on_home' => true,
            'image_width' => 1290,
            'image_height' => 860,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ServiceStatus::Draft,
        ]);
    }

    public function hidden(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ServiceStatus::Hidden,
        ]);
    }

    public function offHome(): static
    {
        return $this->state(fn (array $attributes): array => [
            'show_on_home' => false,
        ]);
    }
}
