<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgrammeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $coach = null;

        if ($this->coach) {
            $coach = [
                'id' => $this->coach->id,
                'name' => $this->coach->name,
                'specialite' => $this->coach->profilCoach?->specialite,
            ];
        }

        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'niveau' => $this->niveau,
            'semaines' => $this->semaines,
            'seances_par_semaine' => $this->seances_par_semaine,
            'description' => $this->description,
            'photo' => $this->urlPhoto(),
            'coach' => $coach,
            'inscrits' => $this->inscriptions_count ?? null,
            'cree_le' => $this->created_at?->toIso8601String(),
        ];
    }
}
