<?php

return [
    'required' => 'Le champ :attribute est obligatoire.',
    'email' => 'Le champ :attribute doit être une adresse e-mail valide.',
    'unique' => 'Ce(tte) :attribute est déjà utilisé(e).',
    'confirmed' => 'La confirmation du champ :attribute ne correspond pas.',
    'min' => ['string' => 'Le champ :attribute doit contenir au moins :min caractères.', 'numeric' => 'Le champ :attribute doit être au moins :min.'],
    'max' => ['string' => 'Le champ :attribute ne doit pas dépasser :max caractères.', 'numeric' => 'Le champ :attribute ne doit pas dépasser :max.', 'file' => 'Le fichier :attribute ne doit pas dépasser :max Ko.'],
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'numeric' => 'Le champ :attribute doit être un nombre.',
    'image' => 'Le fichier :attribute doit être une image.',
    'in' => 'La valeur choisie pour :attribute est invalide.',
    'date' => 'Le champ :attribute doit être une date valide.',
    'after' => 'Le champ :attribute doit être une date future.',
    'exists' => 'La valeur choisie pour :attribute est invalide.',
    'current_password' => 'Le mot de passe actuel est incorrect.',
    'attributes' => [
        'name' => 'nom', 'email' => 'e-mail', 'password' => 'mot de passe', 'title' => 'titre', 'level' => 'niveau',
        'weeks' => 'durée', 'sessions_per_week' => 'séances par semaine', 'description' => 'description',
        'client_id' => 'client', 'scheduled_at' => 'date', 'duration_minutes' => 'durée', 'total_load' => 'charge totale',
        'weight_kg' => 'poids', 'week' => 'semaine', 'phone' => 'téléphone', 'goal' => 'objectif', 'avatar' => 'photo', 'specialty' => 'spécialité', 'bio' => 'biographie',
    ],
];
