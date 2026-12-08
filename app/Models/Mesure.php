<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mesure extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'semaine',
        'charge_totale',
        'poids_kg',
    ];

    protected $casts = [
        'charge_totale' => 'integer',
        'poids_kg' => 'float',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'client_id');
    }
}
