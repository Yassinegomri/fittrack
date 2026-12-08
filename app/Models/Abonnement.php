<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Abonnement extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'formule',
        'prix',
        'statut',
        'fin_le',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'fin_le' => 'date',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'client_id');
    }
}
