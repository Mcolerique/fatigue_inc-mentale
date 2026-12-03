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
            DB::table("inventions")->insert(["id" => 7, "nom_invention" => "une cyber bombe pouvant détruire les ia maléfique", "date_invention" => 2033, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 8, "nom_invention" => "voiture volante (non fonctionnel)" => 2034, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 9, "nom_invention" => "tik tok 2", "date_invention" => 2035, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 10, "nom_invention" => "le blouge (la couleur)", "date_invention" => 2036, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 11, "nom_invention" => "le premier homme sur le soleil", "date_invention" => 2037, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 11, "nom_invention" => "le premier homme mort trop pres du soleil ", "date_invention" => 2037, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 12, "nom_invention" => "premiere base civiles sur la lune", "date_invention" => 2038, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 13, "nom_invention" => "1er livre de developpement personel pour ia", "date_invention" => 2039, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 14, "nom_invention" => "linux 3 (oui on force)", "date_invention" => 2040, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 15, "nom_invention" => "titanfall 3", "date_invention" => 2041, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 16, "nom_invention" => "nerve gear", "date_invention" => 2042, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 17, "nom_invention" => "livraison de bébé a domicile", "date_invention" => 2043, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 18, "nom_invention" => "l'humain pour les nuls", "date_invention" => 2044, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 19, "nom_invention" => "potion de soin", "date_invention" => 2045, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);
            DB::table("inventions")->insert(["id" => 20, "nom_invention" => "balatro 2", "date_invention" => 2046, "ref_image" => "../../chaffy.png", "description" => "est", "createur" => NULL, "validee" = true]);

        }
}
