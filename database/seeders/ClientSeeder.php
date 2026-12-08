<?php

namespace Database\Seeders;

use App\Models\Abonnement;
use App\Models\Inscription;
use App\Models\Mesure;
use App\Models\Programme;
use App\Models\Seance;
use App\Models\Utilisateur;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $noms = [
            'Lina Martin', 'Yanis Bernard', 'Camille Petit', 'Nour Haddad', 'Hugo Leroy',
            'Mariam Said', 'Théo Garnier', 'Salma Idrissi', 'Louis Faure', 'Jade Colin',
        ];

        $formules = [['Essentiel', 19], ['Premium', 39], ['Pro', 59]];
        $titresSeances = ['Haut du corps', 'Bas du corps', 'Cardio et mobilité'];
        $programmes = Programme::orderBy('id')->get();

        foreach ($noms as $index => $nom) {
            $client = Utilisateur::updateOrCreate(
                ['email' => $index === 0 ? 'client@fittrack.test' : 'client'.($index + 1).'@fittrack.test'],
                [
                    'name' => $nom,
                    'password' => 'password',
                    'role' => 'client',
                    'objectif' => 'Gagner en force et en régularité.',
                ]
            );

            $client->forceFill([
                'created_at' => now()->subMonths($index % 6)->subDays($index),
            ])->save();

            $programme = $programmes[$index % $programmes->count()];
            $semaine = min($programme->semaines, 3 + $index % 6);

            Inscription::updateOrCreate(
                ['client_id' => $client->id, 'programme_id' => $programme->id],
                [
                    'semaine_actuelle' => $semaine,
                    'commence_le' => now()->subWeeks($semaine - 1)->toDateString(),
                ]
            );

            for ($semaineMesure = 1; $semaineMesure <= $semaine; $semaineMesure++) {
                Mesure::updateOrCreate(
                    ['client_id' => $client->id, 'semaine' => $semaineMesure],
                    [
                        'charge_totale' => 1000 + $semaineMesure * 120 + $index * 40,
                        'poids_kg' => round(74 - $semaineMesure * 0.3 - $index * 0.5, 1),
                    ]
                );
            }

            [$formule, $prix] = $formules[$index % 3];
            Abonnement::updateOrCreate(
                ['client_id' => $client->id],
                [
                    'formule' => $formule,
                    'prix' => $prix,
                    'statut' => $index === 7 ? 'resilie' : 'actif',
                    'fin_le' => now()->addMonths(1 + $index % 3)->toDateString(),
                ]
            );

            if ($client->seancesClient()->doesntExist()) {
                for ($k = 0; $k < 6; $k++) {
                    Seance::create([
                        'client_id' => $client->id,
                        'coach_id' => $programme->coach_id,
                        'titre' => $titresSeances[$k % 3],
                        'planifiee_le' => now()->subDays($k * 2 + 1)->setTime(18, 0),
                        'duree_minutes' => 60,
                        'terminee' => true,
                    ]);
                }

                for ($k = 1; $k <= 2; $k++) {
                    Seance::create([
                        'client_id' => $client->id,
                        'coach_id' => $programme->coach_id,
                        'titre' => $titresSeances[$k % 3],
                        'planifiee_le' => now()->addDays($k * 2)->setTime(18, 0),
                        'duree_minutes' => 60,
                        'terminee' => false,
                    ]);
                }
            }
        }
    }
}
