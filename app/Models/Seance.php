<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seance extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'coach_id',
        'titre',
        'planifiee_le',
        'duree_minutes',
        'terminee',
    ];

    protected $casts = [
        'planifiee_le' => 'datetime',
        'terminee' => 'boolean',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'client_id');
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'coach_id');
    }
}
