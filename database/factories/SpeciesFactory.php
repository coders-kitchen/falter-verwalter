<?php

namespace Database\Factories;

use App\Models\Family;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Species>
 */
class SpeciesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->create()->id,
            'family_id' => Family::factory()->create()->id,
            'name' => fake()->words(2, true),
            'scientific_name' => fake()->words(2, true),
            'size_category' => fake()->randomElement(['XS', 'S', 'M', 'L', 'XL']),
            'special_features' => fake()->sentence(),
            'generations_per_year' => fake()->numberBetween(1, 3),
            'hibernation_stage' => fake()->randomElement(['egg', 'larva', 'pupa', 'adult']),
            'adult_phagy_level' => fake()->randomElement(['unbekannt', 'monophag', 'oligophag', 'polyphag']),
            'larval_phagy_level' => fake()->randomElement(['unbekannt', 'monophag', 'oligophag', 'polyphag']),
        ];
    }
}
