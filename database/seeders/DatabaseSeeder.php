<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Manga;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $genres = ['Shonen', 'Seinen', 'Shojo', 'Isekai', 'Tranche de vie'];

        foreach ($genres as $nomGenre) {
            $genre = Genre::create([
                'lib_genre' => $nomGenre
            ]);

            Manga::factory(rand(5, 10))->create([
                'genre_id' => $genre->id
            ]);
        }
    }
}