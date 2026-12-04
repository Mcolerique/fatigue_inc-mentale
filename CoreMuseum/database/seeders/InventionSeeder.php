<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('inventions')->insert(['id' => 1, 'nom_invention' => 'Monster en poudre (à sniffer)', 'date_invention' => 2027, 'ref_image' => '../../chaffy.png', 'description' => "Inventé en 2027 par deux devs en IUT cherchant désespérément un stage jour et nuit, commençant à avoir des problèmes de digestion dus à une trop grosse quantité de liquide, ils ont décidé de se réorienter pour devenir chimistes et créer une Monster en poudre. Cela permet de la prendre plus vite par voie nasale et d'avoir de meilleurs effets. Les effets secondaires sont : le sucre dans les poumons, la perte du plaisir du goût. ", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 2, 'nom_invention' => 'linux 2', 'date_invention' => 2028, 'ref_image' => '../../chaffy.png', 'description' => "Après avoir ressuscité, Linus Torvalds a observé ce que les gens avaient fait de son OS, mais ils n'en étaient pas satisfaits. Il a donc décidé de faire sa propre distribution et il l'a appelée Linux 2.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 3, 'nom_invention' => 'un patch note lol equilibré(non en fait un seumomètre)', 'date_invention' => 2029, 'ref_image' => '../../chaffy.png', 'description' => "Des élèves à l'université, frustrés d'avoir l'impression de trop travailler, ont créé un seumomètre : c'est un outil permettant de calculer la quantité de seum dans un humain. Ils l'ont d'abord testé avec eux, puis sur des élèves d'un IUT, mais quand un élève de l'IUT a dit que l'AIUS < CORE, le seumomètre a détecté une quantité de seum dans l'élève de l'AIUS si grande qu'il a explosé. ", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 4, 'nom_invention' => 'un bâtiment informatique sans amiante', 'date_invention' => 2030, 'ref_image' => '../../chaffy.png', 'description' => 'Enfin.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 5, 'nom_invention' => 'Sandevistan', 'date_invention' => 2031, 'ref_image' => '../../chaffy.png', 'description' => "L'État, ayant besoin de plus de puissance militaire pour tabasser des étudiants en manif, ils ont développé le Sandevistan, oui oui, celui que vous pensez. Pour l'instant, il n'est dispo qu'aux CRS, mais il est en développement pour les enfants de moins de 5 ans. ", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 6, 'nom_invention' => 'Une IA dans un robot taille humaine', 'date_invention' => 2032, 'ref_image' => '../../chaffy.png', 'description' => "Pour avoir des assistants taille humaine pouvant faire les tâches ménagères, faire à manger, s'occuper des enfants, pour pouvoir passer chall sans avoir à s'occuper de quoi que ce soit, tels de gros sacs. De toute façon, c'est hyper safe : ils ne risquent pas du tout de se retourner contre nous.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 7, 'nom_invention' => 'une cyber bombe pouvant détruire les ia maléfique', 'date_invention' => 2033, 'ref_image' => '../../chaffy.png', 'description' => 'Bon… ils se sont retournés contre nous.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 8, 'nom_invention' => 'voiture volante (non fonctionnel)', 'date_invention' => 2034, 'ref_image' => '../../chaffy.png', 'description' => "Ça marche comme les hoverboards, mais c'est trop lourd pour voler vrm, et ça a une autonomie de 2 min, mais ça a le mérite d'exister. Y'a des voitures volantes. ", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 9, 'nom_invention' => 'tik tok 2', 'date_invention' => 2035, 'ref_image' => '../../chaffy.png', 'description' => 'Les gens commençaient à se rendre compte de la boucle infernale : il fallait une nouvelle plateforme.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 10, 'nom_invention' => 'le blouge (la couleur)', 'date_invention' => 2036, 'ref_image' => '../../chaffy.png', 'description' => "Amandine avait besoin d'une nouvelle couleur. ", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 11, 'nom_invention' => 'le premier homme sur le soleil', 'date_invention' => 2037, 'ref_image' => '../../chaffy.png', 'description' => 'Grâce à une technologie de vaisseaux spatiaux assistés par IA, les chercheurs Pif et Paf ont pu envoyer une fusée sur le soleil.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 12, 'nom_invention' => 'le premier homme mort trop pres du soleil ', 'date_invention' => 2037, 'ref_image' => '../../chaffy.png', 'description' => "L'homme dans la fusée sur le Soleil n'était pas fait du même matériel que la fusée…", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 13, 'nom_invention' => 'premiere base civiles sur la lune', 'date_invention' => 2038, 'ref_image' => '../../chaffy.png', 'description' => "L'homme dans la fusée sur le Soleil n'était pas fait du même matériel que la fusée…", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 14, 'nom_invention' => '1er livre de developpement personel pour ia', 'date_invention' => 2039, 'ref_image' => '../../chaffy.png', 'description' => "Maintenant qu'elles ont pris une place à part dans la société, elles ont aussi besoin de protéger leur santé mentale.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 15, 'nom_invention' => 'linux 3 (oui on force)', 'date_invention' => 2040, 'ref_image' => '../../chaffy.png', 'description' => "Y'a pas grand-chose, juste un mec qui a mis un skin à Ubuntu et l'a appelé Linux 3.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 16, 'nom_invention' => 'titanfall 3', 'date_invention' => 2041, 'ref_image' => '../../chaffy.png', 'description' => 'Un gars trop fan de Titanfall 2 a passé 25 ans à développer Titanfall 3. Résultat : 67 ventes, le plus gros flop de la semaine.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 17, 'nom_invention' => 'nerve gear', 'date_invention' => 2042, 'ref_image' => '../../chaffy.png', 'description' => 'Le futur du jeu vidéo : pas de piège cette fois-ci, vous pourrez vous déconnecter quand vous voulez.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 18, 'nom_invention' => 'livraison de bébé a domicile', 'date_invention' => 2043, 'ref_image' => '../../chaffy.png', 'description' => 'Pour les gens qui veulent des enfants mais qui ont un trop gros rab de capote, Capcode.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 19, 'nom_invention' => "l'humain pour les nuls", 'date_invention' => 2044, 'ref_image' => '../../chaffy.png', 'description' => "L'IA a besoin de l'IA pour nous comprendre, donc une maison d'édition veut les aider.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 20, 'nom_invention' => 'potion de soin', 'date_invention' => 2045, 'ref_image' => '../../chaffy.png', 'description' => "Pour remplacer les médecins et l'hôpital, l'IA a créé une potion de soin pouvant tout soigner (détruisant plein d'emplois dans la santé et la recherche). ", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 21, 'nom_invention' => 'balatro 2', 'date_invention' => 2046, 'ref_image' => '../../chaffy.png', 'description' => 'Juste trop bien, comme jeu.', 'createur' => null, 'validee' => true]);
    }
}
