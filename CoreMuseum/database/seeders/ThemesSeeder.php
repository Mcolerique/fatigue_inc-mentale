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
        foreach (['medecine', 'informatique', 'science', 'construction', 'mecanique', 'divers', 'litterature'] as $nom) {
            DB::table('themes')->updateOrInsert(['nom' => $nom], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
