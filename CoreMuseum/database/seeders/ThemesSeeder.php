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
        DB::table('themes')->insert(['nom' => 'medecine']);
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
        DB::table('themes')->insert(['nom' => 'gambling']);
    }
}
