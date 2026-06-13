<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Genre;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Manga>
 */
class MangaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => $this->faker->sentence(3), // Un titre de 3 mots
            'couverture' => $this->faker->imageUrl(400, 600, 'manga'), // Une fausse URL d'image
            'prix' => $this->faker->randomFloat(2, 6, 25), // Un prix entre 6€ et 25€ avec 2 décimales
            'genre_id' => Genre::factory(), // Crée automatiquement un genre pour l'associer au manga !
        ];
    }
}
