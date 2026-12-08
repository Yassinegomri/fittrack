<?php

namespace App\Http\Requests;

use App\Models\Programme;
use Illuminate\Foundation\Http\FormRequest;

class StoreProgrammeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->estCoach();
    }

    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'min:5', 'max:120', 'unique:programmes,titre'],
            'niveau' => ['required', 'in:'.implode(',', Programme::NIVEAUX)],
            'semaines' => ['required', 'integer', 'min:1', 'max:52'],
            'seances_par_semaine' => ['required', 'integer', 'min:1', 'max:7'],
            'description' => ['required', 'string', 'min:20', 'max:600'],
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire.',
            'titre.min' => 'Le titre doit contenir au moins 5 caractères.',
            'titre.max' => 'Le titre ne doit pas dépasser 120 caractères.',
            'titre.unique' => 'Un programme porte déjà ce titre.',
            'niveau.required' => 'Le niveau est obligatoire.',
            'niveau.in' => 'Le niveau choisi est invalide.',
            'semaines.required' => 'La durée est obligatoire.',
            'semaines.integer' => 'La durée doit être un nombre entier.',
            'semaines.min' => 'La durée minimale est de 1 semaine.',
            'semaines.max' => 'La durée maximale est de 52 semaines.',
            'seances_par_semaine.required' => 'Le nombre de séances par semaine est obligatoire.',
            'seances_par_semaine.min' => 'Il faut au moins une séance par semaine.',
            'seances_par_semaine.max' => 'Il ne peut pas y avoir plus de 7 séances par semaine.',
            'description.required' => 'La description est obligatoire.',
            'description.min' => 'La description doit contenir au moins 20 caractères.',
            'description.max' => 'La description ne doit pas dépasser 600 caractères.',
        ];
    }
}
