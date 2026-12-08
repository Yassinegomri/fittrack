<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UtilisateurResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $profilCoach = null;

        if ($this->profilCoach) {
            $profilCoach = [
                'specialite' => $this->profilCoach->specialite,
                'biographie' => $this->profilCoach->biographie,
                'note' => (float) $this->profilCoach->note,
                'photo' => url($this->profilCoach->urlPhoto()),
            ];
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'telephone' => $this->telephone,
            'objectif' => $this->objectif,
            'avatar' => $this->urlAvatar(),
            'profil_coach' => $profilCoach,
        ];
    }
}
