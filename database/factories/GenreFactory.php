<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Genre>
 */
class GenreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Génère un mot au hasard pour le genre (ex: Shonen, Seinen...)
            'lib_genre' => $this->faker->randomElement(['Shonen', 'Seinen', 'Shojo', 'Josei', 'Isekai']),
        ];
    }
}
