<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Myuser extends Model
{
    /**
     * Les inventions créées par cet utilisateur.
     */
    public function inventions(): HasMany
    {
        return $this->hasMany(Invention::class, 'createur');
    }
}
