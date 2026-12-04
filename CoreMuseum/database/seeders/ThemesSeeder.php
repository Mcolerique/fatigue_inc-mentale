<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ThemesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
<<<<<<< HEAD
        //
    }
}
=======
        DB::table("themes")->insert(["nom" => "medecine"]);
        DB::table("themes")->insert(["nom" => "informatique"]);
        DB::table("themes")->insert(["nom" => "science"]);
        DB::table("themes")->insert(["nom" => "construction"]);
        DB::table("themes")->insert(["nom" => "mecanique"]);
        DB::table("themes")->insert(["nom" => "divers"]);
        DB::table("themes")->insert(["nom" => "litterature"]);
    }
}
>>>>>>> seeder
