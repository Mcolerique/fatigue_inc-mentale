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
        DB::table('inventions')->insert(['id' => 1, 'nom_invention' => 'Monster en poudre (à sniffer)', 'date_invention' => '2027-01-19', 'ref_image' => 'Monster-en-poudre.png', 'description' => "Inventée en 2027 par deux devs en IUT qui cherchaient désespérément un stage jour et nuit. Commençant à avoir des problèmes de digestion dus à une trop grande quantité de liquide, ils ont décidé de se réorienter pour devenir chimistes et créer une Monster en poudre. Elle permet d'être prise plus vite par voie nasale et d'avoir de meilleurs effets. Les effets secondaires : du sucre dans les poumons et la perte du plaisir du goût.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 2, 'nom_invention' => 'Linux 2', 'date_invention' => '2028-06-09', 'ref_image' => 'Linux-2.jpg', 'description' => "Après avoir été ressuscité, Linus Torvalds a observé ce que les gens avaient fait de son OS. N'en étant pas satisfait, il a décidé de faire sa propre distribution et l'a appelée Linux 2.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 3, 'nom_invention' => 'Un patch note LoL équilibré (non, en fait un seumomètre)', 'date_invention' => '2029-12-05', 'ref_image' => 'Seum-lol.jpeg', 'description' => "Des élèves à l'université, frustrés d'avoir l'impression de trop travailler, ont créé un seumomètre : un outil permettant de mesurer la quantité de seum dans un humain. Ils l'ont d'abord testé sur eux-mêmes, puis sur des élèves d'un IUT. Mais quand un élève de l'IUT a dit que l'AIUS < CORE, le seumomètre a détecté une telle quantité de seum chez l'élève de l'AIUS qu'il a explosé.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 4, 'nom_invention' => 'Un bâtiment informatique sans amiante', 'date_invention' => '2030-05-20', 'ref_image' => 'amiante.jpeg', 'description' => 'Enfin.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 5, 'nom_invention' => 'Sandevistan', 'date_invention' => '2031-09-01', 'ref_image' => 'sandevistan.jpeg', 'description' => "L'État, ayant besoin de plus de puissance militaire pour tabasser des étudiants en manif, a développé le Sandevistan. Oui oui, celui auquel vous pensez ! Pour l'instant, il n'est disponible que pour les CRS, mais une version pour les enfants de moins de 5 ans est en développement.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 6, 'nom_invention' => 'Une IA dans un robot taille humaine', 'date_invention' => '2032-03-30', 'ref_image' => 'terminator.jpg', 'description' => "Pour avoir des assistants taille humaine capables de faire les tâches ménagères, de faire à manger et de s'occuper des enfants, afin de pouvoir passer Challenger sans avoir à s'occuper de quoi que ce soit, tels des gros sacs. De toute façon, c'est hyper safe : ils ne risquent pas du tout de se retourner contre nous.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 7, 'nom_invention' => 'Une cyberbombe pouvant détruire les IA maléfiques', 'date_invention' => '2033-05-13', 'ref_image' => 'Mechant_gpt.png', 'description' => 'Bon... ils se sont retournés contre nous.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 8, 'nom_invention' => 'Voiture volante (non fonctionnelle)', 'date_invention' => '2034-08-25', 'ref_image' => 'aero_clio.jpg', 'description' => "Ça marche comme les hoverboards, mais c'est trop lourd pour vraiment voler et ça a une autonomie de 2 minutes. Mais ça a le mérite d'exister : il y a des voitures volantes !", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 9, 'nom_invention' => 'TikTok 2', 'date_invention' => '2035-08-23', 'ref_image' => 'John_Pork.jpg', 'description' => 'Les gens commençaient à se rendre compte de la boucle infernale, il fallait une nouvelle plateforme.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 10, 'nom_invention' => 'Le blouge (la couleur)', 'date_invention' => '2036-03-13', 'ref_image' => 'blouge.png', 'description' => "Amandine avait besoin d'une nouvelle couleur.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 11, 'nom_invention' => 'Le premier homme sur le Soleil', 'date_invention' => '2037-10-08', 'ref_image' => 'Voyage_soleil.jpg', 'description' => 'Grâce à une technologie de vaisseaux spatiaux assistée par IA, les chercheurs Pif et Paf ont pu envoyer une fusée sur le Soleil.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 12, 'nom_invention' => 'Le premier homme mort trop près du Soleil', 'date_invention' => '2037-11-29', 'ref_image' => 'mort_soleil.png', 'description' => "L'homme dans la fusée envoyée sur le Soleil n'était pas fait du même matériau que la fusée...", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 13, 'nom_invention' => 'Première base civile sur la Lune', 'date_invention' => '2038-08-09', 'ref_image' => 'colonisation-lune.png', 'description' => "Mais vu qu'on peut aller sur le Soleil, il est beaucoup plus simple d'aller sur la Lune.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 14, 'nom_invention' => '1er livre de développement personnel pour IA', 'date_invention' => '2039-08-02', 'ref_image' => 'Développement-personnel.png', 'description' => "Maintenant qu'elles ont pris une place à part entière dans la société, elles ont aussi besoin de protéger leur santé mentale.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 15, 'nom_invention' => 'Linux 3 (oui, on force)', 'date_invention' => '2040-12-25', 'ref_image' => 'Linux-3.jpeg', 'description' => "Il n'y a pas grand-chose : juste un mec qui a mis un skin sur Ubuntu et l'a appelé Linux 3.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 16, 'nom_invention' => 'Titanfall 3', 'date_invention' => '2041-02-03', 'ref_image' => 'Titanfall-3.jpeg', 'description' => 'Un gars trop fan de Titanfall 2 a passé 25 ans à développer Titanfall 3. Résultat : 67 ventes, le plus gros flop de la semaine.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 17, 'nom_invention' => 'NerveGear', 'date_invention' => '2042-05-04', 'ref_image' => 'Nerve-gear.png', 'description' => 'Le futur du jeu vidéo. Pas de piège cette fois-ci : vous pourrez vous déconnecter quand vous voudrez.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 18, 'nom_invention' => 'Livraison de bébés à domicile', 'date_invention' => '2043-11-01', 'ref_image' => 'bebe.jpg', 'description' => 'Pour les gens qui veulent des enfants mais qui ont un trop gros rab de capotes capcode.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 19, 'nom_invention' => "L'humain pour les nuls", 'date_invention' => '2044-06-02', 'ref_image' => 'humain-pour-les-nuls.png', 'description' => "L'IA a besoin d'aide pour nous comprendre, donc une maison d'édition a décidé de l'aider.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 20, 'nom_invention' => 'Potion de soin', 'date_invention' => '2045-07-02', 'ref_image' => 'Popo-de-soin.png', 'description' => "Pour remplacer les médecins et l'hôpital, l'IA a créé une potion de soin capable de tout soigner (détruisant au passage plein d'emplois dans la santé et la recherche).", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 21, 'nom_invention' => 'Balatro 2', 'date_invention' => '2046-07-17', 'ref_image' => 'Balatrotro.png', 'description' => 'Juste trop bien comme jeu.', 'createur' => null, 'validee' => true]);
    }
}
