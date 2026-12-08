<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MesureResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'semaine' => $this->semaine,
            'charge_totale' => $this->charge_totale,
            'poids_kg' => $this->poids_kg,
            'cree_le' => $this->created_at?->toIso8601String(),
        ];
    }
}
