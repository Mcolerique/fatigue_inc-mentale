<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InventionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
        public function run(): void
        {
            DB::table("inventions")->insert(["id" => 1, "nom_invention" => "Monster en poudre (à sniffer)", "date_invention" => 2027, "ref_image" => "../../chaffy.png", "description" => "test", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 2, "linux 2", "date_invention" => 2028, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 3, "nom_invention" => "un patch note lol equilibré", "date_invention" => 2029, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 4, "nom_invention" => "un bâtiment informatique sans amiante", "date_invention" => 2030, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 5, "nom_invention" => "Sans devistan", "date_invention" => 2031, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 6, "nom_invention" => "Une IA dans un robot taille humaine", "date_invention" => 2032, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);

        }
}
