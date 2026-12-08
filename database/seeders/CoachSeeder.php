<?php

namespace Database\Seeders;

use App\Models\Utilisateur;
use Illuminate\Database\Seeder;

class CoachSeeder extends Seeder
{
    public function run(): void
    {
        $coachs = [
            ['Sarah Lambert', 'Musculation et force', 4.9],
            ['Karim Benali', 'Cardio et endurance', 4.8],
            ['Inès Moreau', 'Yoga et mobilité', 4.9],
            ['Mehdi Roux', 'Perte de poids', 4.7],
            ['Amélie Dupont', 'Préparation athlétique', 4.8],
            ['Walid Haddad', 'Boxe fitness', 4.6],
        ];

        foreach ($coachs as $index => [$nom, $specialite, $note]) {
            $coach = Utilisateur::updateOrCreate(
                ['email' => 'coach'.($index + 1).'@fittrack.test'],
                [
                    'name' => $nom,
                    'password' => 'password',
                    'role' => 'coach',
                ]
            );

            $coach->profilCoach()->updateOrCreate([], [
                'specialite' => $specialite,
                'note' => $note,
                'biographie' => 'Coach certifié, spécialisé en '.mb_strtolower($specialite).'.',
            ]);
        }
    }
}
