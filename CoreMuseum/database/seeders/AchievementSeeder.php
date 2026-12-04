<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AchievementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Le code est utilisé côté JS pour débloquer l'achievement : ne pas le modifier.
     */
    public function run(): void
    {
        $achievements = [
            ['code' => 'cliquer-1', 'titre' => 'Premier clic', 'description' => 'Cliquer 1 fois sur le titre et débloquer le clicker.'],
            ['code' => 'cliquer-10', 'titre' => "Échauffement de l'index", 'description' => 'Cliquer 10 fois.'],
            ['code' => 'cliquer-100', 'titre' => 'Révolution industrielle', 'description' => 'Cliquer 100 fois et débloquer les usines.'],
            ['code' => 'cliquer-10000', 'titre' => 'Tendinite', 'description' => 'Cliquer 10 000 fois.'],
            ['code' => 'acheter-grok', 'titre' => "Grok'n'roll", 'description' => 'Acheter Grok.'],
            ['code' => 'acheter-chat', 'titre' => 'Le chat est lancé', 'description' => 'Acheter Chat.'],
            ['code' => 'acheter-gemini', 'titre' => 'Signe des Gémeaux', 'description' => 'Acheter Gemini.'],
            ['code' => 'acheter-copilot', 'titre' => 'Pilote automatique', 'description' => 'Acheter Copilot.'],
            ['code' => 'acheter-claude', 'titre' => 'Enfin un collègue fiable', 'description' => 'Acheter Claude, sans erreur stp.'],
            ['code' => 'prestige-1', 'titre' => 'Nouveau départ', 'description' => 'Prestiger.'],
            ['code' => 'prestige-2', 'titre' => 'Éternel recommencement', 'description' => 'Prestiger 2 fois.'],
            ['code' => 'prestige-3', 'titre' => 'Jamais deux sans trois', 'description' => 'Prestiger 3 fois.'],
            ['code' => 'roulette-double', 'titre' => 'Quitte ou double', 'description' => 'Doubler la mise avec la roulette.'],
            ['code' => 'roulette-tout-perdre', 'titre' => 'La maison gagne toujours', 'description' => 'Perdre à la roulette (×0,5 sur sa mise).'],
            ['code' => 'roulette-10-millions', 'titre' => 'Flambeur', 'description' => 'Gagner un total de 10 000 000 avec la roulette.'],
            ['code' => 'flappy-pingouin', 'titre' => 'Les pingouins volent', 'description' => 'Gagner au Flappy Pingouin.'],
        ];

        foreach ($achievements as $achievement) {
            DB::table('achievements')->updateOrInsert(['code' => $achievement['code']], $achievement);
        }
    }
}
