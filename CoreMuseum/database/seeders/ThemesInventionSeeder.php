<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThemesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('invention_theme')->insert(['1' => 'medecine']);
        DB::table('invention_theme')->insert(['1' => 'informatique']);
        DB::table('invention_theme')->insert(['1' => 'science']);
        DB::table('invention_theme')->insert(['2' => 'informatique']);
        DB::table('invention_theme')->insert(['3' => 'divers']);
        DB::table('invention_theme')->insert(['3' => 'medecine']);
        DB::table('invention_theme')->insert(['3' => 'jeux vidéos']);
        DB::table('invention_theme')->insert(['4' => 'construction']);
        DB::table('invention_theme')->insert(['5' => 'science']);
        DB::table('invention_theme')->insert(['5' => 'medecine']);
        DB::table('invention_theme')->insert(['6' => 'science']);
        DB::table('invention_theme')->insert(['6' => 'mecanique']);
        DB::table('invention_theme')->insert(['6' => 'informatique']);
        DB::table('invention_theme')->insert(['7' => 'informatique']);
        DB::table('invention_theme')->insert(['7' => 'science']);
        DB::table('invention_theme')->insert(['8' => 'science']);
        DB::table('invention_theme')->insert(['8' => 'mecanique']);
        DB::table('invention_theme')->insert(['8' => 'informatique']);
        DB::table('invention_theme')->insert(['9' => 'informatique']);
        DB::table('invention_theme')->insert(['9' => 'divers']);
        DB::table('invention_theme')->insert(['10' => 'science']);
        DB::table('invention_theme')->insert(['10' => 'divers']);
        DB::table('invention_theme')->insert(['11' => 'science']);
        DB::table('invention_theme')->insert(['11' => 'astronomie']);
        DB::table('invention_theme')->insert(['12' => 'science']);
        DB::table('invention_theme')->insert(['12' => 'astronomie']);
        DB::table('invention_theme')->insert(['13' => 'science']);
        DB::table('invention_theme')->insert(['13' => 'astronomie']);
        DB::table('invention_theme')->insert(['14' => 'informatique']);
        DB::table('invention_theme')->insert(['14' => 'litterature']);
        DB::table('invention_theme')->insert(['15' => 'informatique']);
        DB::table('invention_theme')->insert(['16' => 'informatique']);
        DB::table('invention_theme')->insert(['16' => 'jeu vidéos']);
        DB::table('invention_theme')->insert(['17' => 'informatique']);
        DB::table('invention_theme')->insert(['17' => 'jeu vidéos']);
        DB::table('invention_theme')->insert(['17' => 'medecine']);
        DB::table('invention_theme')->insert(['18' => 'divers']);
        DB::table('invention_theme')->insert(['18' => 'traffic d\'etres humains']);
        DB::table('invention_theme')->insert(['19' => 'litterature']);
        DB::table('invention_theme')->insert(['20' => 'science']);
        DB::table('invention_theme')->insert(['20' => 'medecine']);
        DB::table('invention_theme')->insert(['21' => 'jeux vidéos']);
        DB::table('invention_theme')->insert(['21' => 'informatique']);
        DB::table('invention_theme')->insert(['21' => 'gambling']);



    }
}

/*         DB::table('themes')->insert(['nom' => 'medecine']);
           DB::table('themes')->insert(['nom' => 'informatique']);
           DB::table('themes')->insert(['nom' => 'science']);
           DB::table('themes')->insert(['nom' => 'construction']);
           DB::table('themes')->insert(['nom' => 'mecanique']);
           DB::table('themes')->insert(['nom' => 'divers']);
           DB::table('themes')->insert(['nom' => 'litterature']);
           DB::table('themes')->insert(['nom' => 'jeux vidéos']);
           DB::table('themes')->insert(['nom' => 'mécanique']);
           DB::table('themes')->insert(['nom' => 'astronomie']);
           DB::table('themes')->insert(['nom' => 'traffic d\'etres humains']);
*/
