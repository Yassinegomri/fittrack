<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMesureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->estClient();
    }

    public function rules(): array
    {
        return [
            'semaine' => ['required', 'integer', 'min:1', 'max:52'],
            'charge_totale' => ['required', 'integer', 'min:0', 'max:100000'],
            'poids_kg' => ['nullable', 'numeric', 'min:20', 'max:400'],
        ];
    }

    public function messages(): array
    {
        return [
            'semaine.required' => 'La semaine est obligatoire.',
            'semaine.integer' => 'La semaine doit être un nombre entier.',
            'semaine.min' => 'La semaine doit être comprise entre 1 et 52.',
            'semaine.max' => 'La semaine doit être comprise entre 1 et 52.',
            'charge_totale.required' => 'La charge totale est obligatoire.',
            'charge_totale.integer' => 'La charge totale doit être un nombre entier.',
            'charge_totale.min' => 'La charge totale ne peut pas être négative.',
            'poids_kg.numeric' => 'Le poids doit être un nombre.',
            'poids_kg.min' => 'Le poids doit être compris entre 20 et 400 kg.',
            'poids_kg.max' => 'Le poids doit être compris entre 20 et 400 kg.',
        ];
    }
}
