<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $client = null;

        if ($this->client) {
            $client = [
                'id' => $this->client->id,
                'name' => $this->client->name,
            ];
        }

        $coach = null;

        if ($this->coach) {
            $coach = [
                'id' => $this->coach->id,
                'name' => $this->coach->name,
            ];
        }

        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'planifiee_le' => $this->planifiee_le?->toIso8601String(),
            'duree_minutes' => $this->duree_minutes,
            'terminee' => (bool) $this->terminee,
            'client' => $client,
            'coach' => $coach,
        ];
    }
}
