<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MyusersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('myusers')->updateOrInsert(
            ['email' => 'admin@gmail.com'],
            [
                'identifiant' => 'admin',
                'mot_de_passe' => Hash::make('motdepasse'),
                'date_demande_suppression' => null,
                'conservation' => 'longue',
                'role' => 'admin',
                'statut' => 'valide',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
