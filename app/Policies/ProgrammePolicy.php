<?php

namespace App\Policies;

use App\Models\Programme;
use App\Models\Utilisateur;

class ProgrammePolicy
{
    public function modifier(Utilisateur $utilisateur, Programme $programme): bool
    {
        return $utilisateur->estAdmin()
            || $programme->coach_id === $utilisateur->id;
    }

    public function supprimer(Utilisateur $utilisateur, Programme $programme): bool
    {
        return $this->modifier($utilisateur, $programme);
    }
}
