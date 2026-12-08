<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'programme_id',
        'semaine_actuelle',
        'commence_le',
    ];

    protected $casts = [
        'commence_le' => 'date',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'client_id');
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }

    public function pourcentage(): int
    {
        $total = max(1, (int) $this->programme->semaines);

        return (int) min(100, round($this->semaine_actuelle / $total * 100));
    }
}
