<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * L'ancien seeder enregistrait seulement l'année (ex. 2027) au lieu d'une date complète,
 * ce qui cassait le tri par date face aux inventions créées via le formulaire (ex. 2031-04-12).
 * Convertit ces années en dates au 1er janvier (2027 → 2027-01-01).
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('inventions')
            ->select(['id', 'date_invention'])
            ->orderBy('id')
            ->each(function (object $invention): void {
                if (preg_match('/^\d{4}$/', (string) $invention->date_invention)) {
                    DB::table('inventions')
                        ->where('id', $invention->id)
                        ->update(['date_invention' => $invention->date_invention.'-01-01']);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rien à annuler : une date complète reste valide pour la colonne.
    }
};
