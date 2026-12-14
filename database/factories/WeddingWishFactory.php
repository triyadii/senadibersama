<?php

namespace Database\Factories;

use App\Models\WeddingWish;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WeddingWish>
 */
class WeddingWishFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'guest_name' => $this->faker->name(),
            'attendance' => $this->faker->randomElement(['hadir', 'ragu', 'berhalangan']),
            'guest_count' => $this->faker->numberBetween(1, 3),
            'message' => $this->faker->sentence(12),
        ];
    }
}
