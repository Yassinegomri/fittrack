<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class Utilisateur extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telephone',
        'objectif',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function profilCoach(): HasOne
    {
        return $this->hasOne(ProfilCoach::class, 'user_id');
    }

    public function programmes(): HasMany
    {
        return $this->hasMany(Programme::class, 'coach_id');
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'client_id');
    }

    public function seancesClient(): HasMany
    {
        return $this->hasMany(Seance::class, 'client_id');
    }

    public function seancesCoach(): HasMany
    {
        return $this->hasMany(Seance::class, 'coach_id');
    }

    public function mesures(): HasMany
    {
        return $this->hasMany(Mesure::class, 'client_id');
    }

    public function abonnement(): HasOne
    {
        return $this->hasOne(Abonnement::class, 'client_id')->latest('id');
    }

    public function routeTableauDeBord(): string
    {
        if ($this->role === 'admin') {
            return 'admin.tableau-de-bord';
        }

        if ($this->role === 'coach') {
            return 'coach.tableau-de-bord';
        }

        return 'client.tableau-de-bord';
    }

    public function urlAvatar(): ?string
    {
        return $this->avatar ? Storage::disk('public')->url($this->avatar) : null;
    }

    public function initiale(): string
    {
        return mb_strtoupper(mb_substr($this->name, 0, 1));
    }

    public function estAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function estCoach(): bool
    {
        return $this->role === 'coach';
    }

    public function estClient(): bool
    {
        return $this->role === 'client';
    }
}
