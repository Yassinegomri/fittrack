<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $specialite = ['nullable', 'string', 'max:100'];

        if ($this->user()->estCoach()) {
            $specialite = ['required', 'string', 'max:100'];
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                'unique:users,email,'.$this->user()->id,
            ],
            'telephone' => ['nullable', 'string', 'max:30'],
            'objectif' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'specialite' => $specialite,
            'biographie' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.email' => 'L’adresse e-mail n’est pas valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'avatar.image' => 'Le fichier doit être une image.',
            'avatar.max' => 'L’image ne doit pas dépasser 2 Mo.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'specialite.required' => 'La spécialité est obligatoire pour un coach.',
            'specialite.max' => 'La spécialité ne doit pas dépasser 100 caractères.',
            'biographie.max' => 'La présentation ne doit pas dépasser 1000 caractères.',
        ];
    }
}
