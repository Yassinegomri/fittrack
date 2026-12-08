<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfilCoach extends Model
{
    use HasFactory;

    protected $table = 'profils_coachs';

    protected $fillable = [
        'user_id',
        'specialite',
        'biographie',
        'note',
        'photo',
    ];

    protected $casts = [
        'note' => 'decimal:1',
    ];

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'user_id');
    }

    public function urlPhoto(): string
    {
        return $this->photo ? asset($this->photo) : asset('images/coach-defaut.svg');
    }
}
