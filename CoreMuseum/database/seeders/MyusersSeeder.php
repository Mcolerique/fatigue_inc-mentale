<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MyusersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("myusers")->insert(['identifiant' => 'admin', 'mot_de_passe' => password_hash('motdepasse'), 'email' => 'admin@gmail.com', 'date_demande_suppresion' => null, 'conservation' => 'longue', 'role' => 'admin', 'status' => 'valide']);
    }
}
