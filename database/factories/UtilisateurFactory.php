<?php

namespace Database\Factories;

use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<Utilisateur>
 */
class UtilisateurFactory extends Factory
{
    protected $model = Utilisateur::class;

    protected static ?string $motDePasse;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$motDePasse ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => 'client',
        ];
    }

    public function admin(): static
    {
        return $this->state(function () {
            return ['role' => 'admin'];
        });
    }

    public function coach(): static
    {
        return $this->state(function () {
            return ['role' => 'coach'];
        });
    }

    public function client(): static
    {
        return $this->state(function () {
            return ['role' => 'client'];
        });
    }
}
