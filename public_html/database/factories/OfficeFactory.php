<?php

namespace Database\Factories;

use App\Models\Office;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Office>
 */
class OfficeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->city().' office',
            'address' => fake()->address(),
            'phone' => null,
            'email' => null,
            'sort_order' => 99,
            'is_visible' => true,
        ];
    }
}
