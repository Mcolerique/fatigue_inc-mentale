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
     * Dossier des images importées par les utilisateurs, sur le disque "public"
     * (storage/app/public, servi via /storage). Il est hors de public/img, que le
     * déploiement (rsync --delete) remet à l'identique du dépôt.
     */
    public const UPLOAD_DIRECTORY = 'inventions';

    /**
     * Supprime l'image importée quand l'invention est supprimée, sauf si une autre
     * invention l'utilise encore. Les images du seeder (public/img) ne sont jamais
     * supprimées : elles font partie du dépôt.
     */
    protected static function booted(): void
    {
        static::deleted(function (Invention $invention): void {
            if (! $invention->hasUploadedImage()) {
                return;
            }

            $imageStillUsed = static::where('ref_image', $invention->ref_image)->exists();

            if (! $imageStillUsed) {
                Storage::disk('public')->delete($invention->ref_image);
            }
        });
    }

    /**
     * Vrai si l'image a été importée depuis le site (et non fournie par le seeder).
     */
    public function hasUploadedImage(): bool
    {
        return str_starts_with((string) $this->ref_image, self::UPLOAD_DIRECTORY.'/');
    }

    /**
     * URL publique de l'image : /storage/inventions/... pour une image importée,
     * /img/... pour une image du seeder.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn (): string => $this->hasUploadedImage()
            ? asset('storage/'.$this->ref_image)
            : asset('img/'.$this->ref_image));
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
