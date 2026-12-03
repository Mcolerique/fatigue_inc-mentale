<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Theme extends Model
{
    protected $fillable = ['nom'];

    /**
     * Les inventions associées à ce thème.
     */
    public function inventions(): BelongsToMany
    {
        return $this->belongsToMany(Invention::class)->withTimestamps();
    }
}
