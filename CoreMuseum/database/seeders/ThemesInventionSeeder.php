<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Associe les inventions d'InventionSeeder à leurs thèmes (table pivot invention_theme).
 * À lancer après InventionSeeder et ThemesSeeder.
 */
class ThemesInventionSeeder extends Seeder
{
    /**
     * Thèmes de chaque invention : id de l'invention => noms des thèmes (tels que dans ThemesSeeder).
     *
     * @var array<int, list<string>>
     */
    private const THEMES_PAR_INVENTION = [
        1 => ['medecine', 'informatique', 'science'],
        2 => ['informatique'],
        3 => ['divers', 'medecine', 'jeux vidéos'],
        4 => ['construction'],
        5 => ['science', 'medecine'],
        6 => ['science', 'mecanique', 'informatique'],
        7 => ['informatique', 'science'],
        8 => ['science', 'mecanique', 'informatique'],
        9 => ['informatique', 'divers'],
        10 => ['science', 'divers'],
        11 => ['science', 'astronomie'],
        12 => ['science', 'astronomie'],
        13 => ['science', 'astronomie'],
        14 => ['informatique', 'litterature'],
        15 => ['informatique'],
        16 => ['informatique', 'jeux vidéos'],
        17 => ['informatique', 'jeux vidéos', 'medecine'],
        18 => ['divers', "traffic d'etres humains"],
        19 => ['litterature'],
        20 => ['science', 'medecine'],
        21 => ['jeux vidéos', 'informatique', 'gambling'],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // nom du thème => id
        $themeIds = DB::table('themes')->pluck('id', 'nom');

        $liens = [];

        foreach (self::THEMES_PAR_INVENTION as $inventionId => $nomsThemes) {
            foreach ($nomsThemes as $nomTheme) {
                if (! $themeIds->has($nomTheme)) {
                    throw new RuntimeException("Thème « {$nomTheme} » introuvable : vérifiez ThemesSeeder.");
                }

                $liens[] = [
                    'invention_id' => $inventionId,
                    'theme_id' => $themeIds[$nomTheme],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('invention_theme')->insert($liens);
    }
}
