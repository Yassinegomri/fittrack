<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Programme extends Model
{
    use HasFactory;

    public const NIVEAUX = ['Débutant', 'Intermédiaire', 'Avancé'];

    protected $fillable = [
        'coach_id',
        'titre',
        'niveau',
        'semaines',
        'seances_par_semaine',
        'description',
        'photo',
    ];

    public function coach(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'coach_id');
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class);
    }

    public function urlPhoto(): string
    {
        return $this->photo ? asset($this->photo) : asset('images/programme-defaut.svg');
    }
}
