<?php

namespace App\Models;

use Database\Factories\InventionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Invention extends Model
{
    /** @use HasFactory<InventionFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['nom_invention', 'date_invention', 'ref_image', 'description', 'createur', 'validee'];

    protected function casts(): array
    {
        return ['validee' => 'boolean'];
    }

    /**
     * L'utilisateur qui a proposé l'invention.
     */
    public function auteur(): BelongsTo
    {
        return $this->belongsTo(Myuser::class, 'createur');
    }

    /**
     * Les thèmes de l'invention.
     */
    public function themes(): BelongsToMany
    {
        return $this->belongsToMany(Theme::class)->withTimestamps();
    }
}
