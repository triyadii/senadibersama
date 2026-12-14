<?php

namespace Database\Factories;

use App\Models\WeddingGuest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WeddingGuest>
 */
class WeddingGuestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'group_label' => $this->faker->randomElement(['Keluarga', 'Teman Kantor', 'Teman Kuliah', 'Sahabat']),
            'phone' => null,
            'is_sent' => false,
        ];
    }
}
