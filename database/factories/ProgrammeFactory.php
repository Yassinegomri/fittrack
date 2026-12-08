<?php

namespace Database\Factories;

use App\Models\Programme;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Programme>
 */
class ProgrammeFactory extends Factory
{
    protected $model = Programme::class;

    public function definition(): array
    {
        return [
            'coach_id' => Utilisateur::factory()->coach(),
            'titre' => fake()->unique()->sentence(4),
            'niveau' => fake()->randomElement(Programme::NIVEAUX),
            'semaines' => fake()->numberBetween(4, 12),
            'seances_par_semaine' => fake()->numberBetween(2, 5),
            'description' => fake()->paragraphs(2, true),
            'photo' => null,
        ];
    }
}
