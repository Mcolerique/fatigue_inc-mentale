<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Invention extends Model
{
    /**
     * L'utilisateur qui a créé l'invention (colonne `createur`).
     */
    public function auteur(): BelongsTo
    {
        return $this->belongsTo(Myuser::class, 'createur');
    }

    /**
     * Les thèmes (tags) de l'invention.
     */
    public function themes(): BelongsToMany
    {
        return $this->belongsToMany(Theme::class)->withTimestamps();
    }
}
