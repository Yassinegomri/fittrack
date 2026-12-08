<?php

namespace Database\Seeders;

use App\Models\Programme;
use App\Models\Utilisateur;
use Illuminate\Database\Seeder;

class ProgrammeSeeder extends Seeder
{
    public function run(): void
    {
        $programmes = [
            ['Prise de masse 12 semaines', 'Intermédiaire', 12, 4, 'Un split haut/bas du corps avec surcharge progressive pour construire du muscle.', 0],
            ['Premiers pas en salle', 'Débutant', 6, 3, 'Apprends les mouvements de base, en sécurité, avec des séances de 45 minutes.', 3],
            ['Cardio 10 km', 'Intermédiaire', 8, 4, 'Fractionné, sorties longues et récupération pour courir 10 km sans t’arrêter.', 1],
            ['Sèche et définition', 'Avancé', 10, 5, 'Musculation et circuits métaboliques pour perdre du gras en gardant ta masse.', 0],
            ['Mobilité du matin', 'Débutant', 4, 5, 'Vingt minutes d’étirements et de yoga pour bien démarrer la journée.', 2],
            ['Explosivité et vitesse', 'Avancé', 8, 4, 'Pliométrie, sprints et force explosive pour les sports collectifs.', 4],
        ];

        foreach ($programmes as $index => [$titre, $niveau, $semaines, $parSemaine, $description, $coachIndex]) {
            $coach = Utilisateur::where('email', 'coach'.($coachIndex + 1).'@fittrack.test')->firstOrFail();

            Programme::updateOrCreate(
                ['titre' => $titre],
                [
                    'coach_id' => $coach->id,
                    'niveau' => $niveau,
                    'semaines' => $semaines,
                    'seances_par_semaine' => $parSemaine,
                    'description' => $description,
                ]
            );
        }
    }
}
