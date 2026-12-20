<?php

namespace Database\Factories;

use App\Models\ContactChannel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactChannel>
 */
class ContactChannelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => 'phone',
            'label' => null,
            'value' => '+91 9'.fake()->numerify('#### #####'),
            'sort_order' => 99,
            'is_visible' => true,
        ];
    }

    /**
     * An email address instead of a phone number.
     */
    public function email(): static
    {
        return $this->state(fn (array $attributes): array => ['type' => 'email', 'value' => fake()->unique()->safeEmail()]);
    }
}
