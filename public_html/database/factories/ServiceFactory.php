<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(3, true));

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'tag' => fake()->words(2, true),
            'description' => fake()->sentence(16),
            'points' => [fake()->sentence(5), fake()->sentence(5)],
            'vehicles' => 'Tata Ace',
            'cta_label' => 'Request a quote',
            'image_path' => 'images/photos/highway-freight.webp',
            'image_alt' => fake()->sentence(6),
            'image_width' => 1920,
            'image_height' => 1280,
            'image_position' => '50% 50%',
            'sort_order' => 99,
            'is_visible' => true,
        ];
    }

    /**
     * A service hidden from the website.
     */
    public function hidden(): static
    {
        return $this->state(fn (array $attributes): array => ['is_visible' => false]);
    }
}
