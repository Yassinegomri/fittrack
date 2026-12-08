<?php

namespace App\Policies;

use App\Models\Seance;
use App\Models\Utilisateur;

class SeancePolicy
{
    public function annuler(Utilisateur $utilisateur, Seance $seance): bool
    {
        return $utilisateur->estAdmin()
            || $seance->coach_id === $utilisateur->id;
    }
}
