<?php

namespace App\Models;

use App\StatutCompte;
use Database\Factories\MyuserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Myuser extends Authenticatable
{
    /** @use HasFactory<MyuserFactory> */
    use HasFactory;

    protected $fillable = ['identifiant', 'mot_de_passe', 'conservation'];

    protected $hidden = ['mot_de_passe'];

    protected $attributes = [
        'statut' => 'attente',
        'role' => 'user',
    ];

    protected function casts(): array
    {
        return [
            'mot_de_passe' => 'hashed', // hache automatiquement le mot de passe
            'date_demande_suppression' => 'datetime',
            'statut' => StatutCompte::class,
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'mot_de_passe';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function inventions(): HasMany
    {
        return $this->hasMany(Invention::class, 'createur');
    }

    /**
     * Les achievements débloqués par l'utilisateur
     * (la date de déblocage est dans pivot->created_at).
     */
    public function achievements(): BelongsToMany
    {
        return $this->belongsToMany(Achievement::class)->withTimestamps();
    }
}
