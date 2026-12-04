<?php

namespace App\Models;

use Database\Factories\InventionFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class Invention extends Model
{
    /** @use HasFactory<InventionFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['nom_invention', 'date_invention', 'ref_image', 'description', 'createur', 'validee'];

    /**
     * Supprime l'image de l'invention (disque "inventions" = public/img)
     * quand l'invention est supprimée, sauf si une autre invention l'utilise encore.
     */
    protected static function booted(): void
    {
        static::deleted(function (Invention $invention): void {
            $imageStillUsed = static::where('ref_image', $invention->ref_image)->exists();

            if ($invention->ref_image && ! $imageStillUsed) {
                Storage::disk('inventions')->delete($invention->ref_image);
            }
        });
    }

    protected function casts(): array
    {
        return ['validee' => 'boolean'];
    }

    /**
     * Date de l'invention au format européen (jour/mois/année), pour l'affichage.
     * La colonne reste stockée en Y-m-d pour que le tri par date fonctionne.
     */
    protected function dateInventionFormatee(): Attribute
    {
        return Attribute::get(fn (): string => Carbon::parse($this->date_invention)->format('d/m/Y'));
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
