<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSeanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->estCoach();
    }

    public function rules(): array
    {
        return [
            'client_id' => ['required', 'integer', 'exists:users,id'],
            'titre' => ['required', 'string', 'max:120'],
            'planifiee_le' => ['required', 'date', 'after:now'],
            'duree_minutes' => ['required', 'integer', 'min:15', 'max:240'],
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required' => 'Veuillez choisir un client.',
            'client_id.exists' => 'Le client choisi est invalide.',
            'titre.required' => 'L’intitulé de la séance est obligatoire.',
            'titre.max' => 'L’intitulé ne doit pas dépasser 120 caractères.',
            'planifiee_le.required' => 'La date et l’heure sont obligatoires.',
            'planifiee_le.date' => 'La date choisie est invalide.',
            'planifiee_le.after' => 'La séance doit être planifiée dans le futur.',
            'duree_minutes.required' => 'La durée est obligatoire.',
            'duree_minutes.min' => 'La durée minimale est de 15 minutes.',
            'duree_minutes.max' => 'La durée maximale est de 240 minutes.',
        ];
    }
}
