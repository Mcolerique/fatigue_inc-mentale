<?php

namespace App\Models;

use App\StatutCompte;
use Database\Factories\MyuserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

class Myuser extends Authenticatable
{
    /** @use HasFactory<MyuserFactory> */
    use HasFactory, Notifiable;

    /**
     * Délai avant la fermeture définitive, en jours, selon la durée de conservation choisie.
     *
     * @var array<string, int>
     */
    public const DELAIS_CONSERVATION = [
        'courte' => 30,
        'longue' => 365,
    ];

    /**
     * Le rappel est envoyé ce nombre de jours avant la fermeture définitive.
     */
    public const JOURS_RAPPEL_AVANT_FERMETURE = 7;

    protected $fillable = ['identifiant', 'mot_de_passe', 'conservation'];

    protected $hidden = ['mot_de_passe'];

    protected $attributes = [
        'statut' => 'attente',
        'conservation' => 'courte', // choisie seulement au moment de programmer la fermeture
        'role' => 'user',
    ];

    protected function casts(): array
    {
        return [
            'mot_de_passe' => 'hashed', // hache automatiquement le mot de passe
            'date_demande_suppression' => 'datetime',
            'date_fermeture' => 'datetime',
            'rappel_fermeture_envoye_le' => 'datetime',
            'statut' => StatutCompte::class,
            'statut_avant_fermeture' => StatutCompte::class,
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

    public function hasScheduledClosure(): bool
    {
        return $this->statut === StatutCompte::Suppression && $this->date_fermeture !== null;
    }

    /**
     * Programme la fermeture du compte : l'échéance dépend de la durée de conservation.
     * Le statut actuel est gardé pour pouvoir annuler.
     */
    public function scheduleClosure(string $conservation): void
    {
        $now = Carbon::now();

        $this->forceFill([
            'conservation' => $conservation,
            'statut_avant_fermeture' => $this->statut,
            'statut' => StatutCompte::Suppression,
            'date_demande_suppression' => $now,
            'date_fermeture' => $now->copy()->addDays(self::DELAIS_CONSERVATION[$conservation]),
            'rappel_fermeture_envoye_le' => null,
        ])->save();
    }

    /**
     * Annule une fermeture programmée et rend au compte son statut d'avant.
     */
    public function cancelClosure(): void
    {
        $this->forceFill([
            'statut' => $this->statut_avant_fermeture ?? StatutCompte::Attente,
            'statut_avant_fermeture' => null,
            'date_demande_suppression' => null,
            'date_fermeture' => null,
            'rappel_fermeture_envoye_le' => null,
        ])->save();
    }

    /**
     * Supprime définitivement le compte et ses données personnelles.
     * Les inventions publiées restent au musée sans auteur ; celles en attente sont supprimées.
     */
    public function closeDefinitively(): void
    {
        $this->inventions()->where('validee', false)->get()->each->delete();
        $this->inventions()->update(['createur' => null]);
        $this->notifications()->delete();
        $this->delete();
    }

    /**
     * Comptes dont la fermeture est programmée.
     *
     * @param  Builder<Myuser>  $query
     */
    public function scopeClosureScheduled(Builder $query): void
    {
        $query->where('statut', StatutCompte::Suppression)->whereNotNull('date_fermeture');
    }
}
