<?php

namespace Database\Factories;

use App\Models\Inscription;
use App\Models\Programme;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inscription>
 */
class InscriptionFactory extends Factory
{
    protected $model = Inscription::class;

    public function definition(): array
    {
        return [
            'client_id' => Utilisateur::factory()->client(),
            'programme_id' => Programme::factory(),
            'semaine_actuelle' => fake()->numberBetween(1, 4),
            'commence_le' => now()->subWeeks(2)->toDateString(),
        ];
    }
}
