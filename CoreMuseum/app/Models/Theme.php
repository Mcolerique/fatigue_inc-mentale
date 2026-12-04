<?php

namespace App\Models;

use Database\Factories\ThemeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Theme extends Model
{
    /** @use HasFactory<ThemeFactory> */
    use HasFactory;

    protected $fillable = ['nom'];

    /**
     * Les inventions associées à ce thème.
     */
    public function inventions(): BelongsToMany
    {
        return $this->belongsToMany(Invention::class)->withTimestamps();
    }
}
