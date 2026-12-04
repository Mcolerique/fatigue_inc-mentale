<?php

namespace Database\Seeders;

<<<<<<< HEAD
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
=======
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
>>>>>>> seeder

class InventionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
<<<<<<< HEAD
    public function run(): void
    {
        DB::table('inventions')->insert(['id' => 1, 'nom_invention' => 'Monster en poudre (à sniffer)', 'date_invention' => 2027, 'ref_image' => 'chaffy.png', 'description' => "inventé en 2027 par deux dev en IUT cherchant déséspérément un stage jour et nuit, commençeant a avoir des probleme de digestion dû a une trop grosse quantité de liquide ils ont décider de se réorienter pour devenir chimiste et créer une monster en poudre , cela permet de le prendre plus vite par voie nasale et d'avoir de meilleurs effet , les effet secondaire sont le sucre dans les poumons , perte du plaisir du gout ", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 2, 'nom_invention' => 'linux 2', 'date_invention' => 2028, 'ref_image' => 'chaffy.png', 'description' => "apres avoir réssuscité linus torvald a observé ce que les gens avait fait de son OS mais ils n'en etait satifait il a donc décidé de faire sa propre distribution et il l'a apellé linux 2", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 3, 'nom_invention' => 'un patch note lol equilibré(non en fait un seumomètre)', 'date_invention' => 2029, 'ref_image' => 'chaffy.png', 'description' => "Des éleves a l'université frustrés d'avoir l'impression de trop travailler ont créé un seumomètre , c'est un outil permettant de calculer la quantité de seum dans un humain , ils l'ont d'abord avec eux puis sur des élèves d'un iut mais quant un élève de l'iut a dit que l'aius < CORE le seumometre a detecté une quantité de seum dans l'élève de l'aius qu'il a explosé ", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 4, 'nom_invention' => 'un bâtiment informatique sans amiante', 'date_invention' => 2030, 'ref_image' => 'chaffy.png', 'description' => 'enfin', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 5, 'nom_invention' => 'Sandevistan', 'date_invention' => 2031, 'ref_image' => 'chaffy.png', 'description' => "L etat ayant besoin de plus de puissance militaire pour tabasser des etudiants en manif ils ont développé le sandevistan , oui oui celui que vous pensez pour l'instant il n'est dispo qu'aux crs mais il est en développement pour les enfant de moins de 5 ans ", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 6, 'nom_invention' => 'Une IA dans un robot taille humaine', 'date_invention' => 2032, 'ref_image' => 'chaffy.png', 'description' => "pour avoir des assistant taille humaine pouvant faire les taches ménagères , faire a manger , s'occuper des enfant , pour pouvoir passer chall sans avoir a s'occuper de quoi que ce soit tels des gros sacs. de toute facon c'est hyper safe ils ne risque pas du tout de se retourner contre nous.", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 7, 'nom_invention' => 'une cyber bombe pouvant détruire les ia maléfique', 'date_invention' => 2033, 'ref_image' => 'chaffy.png', 'description' => 'Bon... ils se sont retourné contre nous.', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 8, 'nom_invention' => 'voiture volante (non fonctionnel)', 'date_invention' => 2034, 'ref_image' => 'chaffy.png', 'description' => "ca marche comme les hoverboard mais c'est trop lourd pour voler vrm et ca une autonomie de 2 min mais ca a le merite d'exister ya des voiture volantes ", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 9, 'nom_invention' => 'tik tok 2', 'date_invention' => 2035, 'ref_image' => 'chaffy.png', 'description' => 'Les gens commencait a se rendre compte de la boucle infernale , il fallait une nouvelle plateforme', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 10, 'nom_invention' => 'le blouge (la couleur)', 'date_invention' => 2036, 'ref_image' => 'chaffy.png', 'description' => "amandine avait besoin d'une nouvelle couleur ", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 11, 'nom_invention' => 'le premier homme sur le soleil', 'date_invention' => 2037, 'ref_image' => 'chaffy.png', 'description' => 'grace a une techologie de vaissaux spatiaux assisté par ia les chercheurs pif et paf on pu envoyer une fusée sur le soleil', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 12, 'nom_invention' => 'le premier homme mort trop pres du soleil ', 'date_invention' => 2037, 'ref_image' => 'chaffy.png', 'description' => "l'homme dans la fusée sur le soleil n'était pas fait du meme materiel que la fusée...", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 13, 'nom_invention' => 'premiere base civiles sur la lune', 'date_invention' => 2038, 'ref_image' => 'chaffy.png', 'description' => "mais vu qu'on peut aller sur le soleil il est beaucoup plus simple d'aller sur la lune", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 14, 'nom_invention' => '1er livre de developpement personel pour ia', 'date_invention' => 2039, 'ref_image' => 'chaffy.png', 'description' => "maintenant qu'elles ont pris une place a part dans la société elles ont aussi besoin de protéger leur santé mentale ", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 15, 'nom_invention' => 'linux 3 (oui on force)', 'date_invention' => 2040, 'ref_image' => 'chaffy.png', 'description' => "ya pas grand chose juste un mec qui a mis un skin a ubuntu et l'a apellé linux 3", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 16, 'nom_invention' => 'titanfall 3', 'date_invention' => 2041, 'ref_image' => 'chaffy.png', 'description' => 'un gars trop fan de titanfall 2 a passé 25 ans a développer titanfall 3 , résultat 67 ventes , le plus gros flop de la semaine', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 17, 'nom_invention' => 'nerve gear', 'date_invention' => 2042, 'ref_image' => 'chaffy.png', 'description' => 'le futur du jeux vidéo , pas de piège cette fois ci vous pourrez vous déconnecter quant vous voulez .', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 18, 'nom_invention' => 'livraison de bébé a domicile', 'date_invention' => 2043, 'ref_image' => 'chaffy.png', 'description' => 'pour les gens qui veulent des enfant mais qui ont un trop gros rab de capote capcode', 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 19, 'nom_invention' => "l'humain pour les nuls", 'date_invention' => 2044, 'ref_image' => 'chaffy.png', 'description' => "l'ia a besoin de l'ia pour nous comprendre donc une maison d'édition veut les aider", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 20, 'nom_invention' => 'potion de soin', 'date_invention' => 2045, 'ref_image' => 'chaffy.png', 'description' => "pour remplacer les medecins et l'hopital l'ia a créé une potion de soin pouvant tout soigner (détruisant plein d'emploi dans la santé et la recherche) ", 'createur' => null, 'validee' => true]);

        DB::table('inventions')->insert(['id' => 21, 'nom_invention' => 'balatro 2', 'date_invention' => 2046, 'ref_image' => 'chaffy.png', 'description' => 'juste trop bien comme jeu', 'createur' => null, 'validee' => true]);
    }
=======
        public function run(): void
        {
            DB::table("inventions")->insert(["id" => 1, "nom_invention" => "Monster en poudre (à sniffer)", "date_invention" => 2027, "ref_image" => "../../chaffy.png", "description" => "inventé en 2027 par deux dev en IUT cherchant déséspérément un stage jour et nuit, commençeant a avoir des probleme de digestion dû a une trop grosse quantité de liquide ils ont décider de se réorienter pour devenir chimiste et créer une monster en poudre , cela permet de le prendre plus vite par voie nasale et d'avoir de meilleurs effet , les effet secondaire sont le sucre dans les poumons , perte du plaisir du gout ", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 2, "linux 2", "date_invention" => 2028, "ref_image" => "../../chaffy.png", "description" => "apres avoir réssuscité linus torvald a observé ce que les gens avait fait de son OS mais ils n'en etait satifait il a donc décidé de faire sa propre distribution et il l'a apellé linux 2", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 3, "nom_invention" => "un patch note lol equilibré(non en fait un seumomètre)", "date_invention" => 2029, "ref_image" => "../../chaffy.png", "description" => "Des éleves a l'université frustrés d'avoir l'impression de trop travailler ont créé un seumomètre , c'est un outil permettant de calculer la quantité de seum dans un humain , ils l'ont d'abord avec eux puis sur des élèves d'un iut mais quant un élève de l'iut a dit que l'aius < CORE le seumometre a detecté une quantité de seum dans l'élève de l'aius qu'il a explosé ", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 4, "nom_invention" => "un bâtiment informatique sans amiante", "date_invention" => 2030, "ref_image" => "../../chaffy.png", "description" => "enfin", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 5, "nom_invention" => "Sandevistan", "date_invention" => 2031, "ref_image" => "../../chaffy.png", "description" => "L etat ayant besoin de plus de puissance militaire pour tabasser des etudiants en manif ils ont développé le sandevistan , oui oui celui que vous pensez pour l'instant il n'est dispo qu'aux crs mais il est en développement pour les enfant de moins de 5 ans ", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 6, "nom_invention" => "Une IA dans un robot taille humaine", "date_invention" => 2032, "ref_image" => "../../chaffy.png", "description" => "pour avoir des assistant taille humaine pouvant faire les taches ménagères , faire a manger , s'occuper des enfant , pour pouvoir passer chall sans avoir a s'occuper de quoi que ce soit tels des gros sacs. de toute facon c'est hyper safe ils ne risque pas du tout de se retourner contre nous.", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 7, "nom_invention" => "une cyber bombe pouvant détruire les ia maléfique", "date_invention" => 2033, "ref_image" => "../../chaffy.png", "description" => "Bon... ils se sont retourné contre nous.", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 8, "nom_invention" => "voiture volante (non fonctionnel)" => 2034, "ref_image" => "../../chaffy.png", "description" => "ca marche comme les hoverboard mais c'est trop lourd pour voler vrm et ca une autonomie de 2 min mais ca a le merite d'exister ya des voiture volantes ", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 9, "nom_invention" => "tik tok 2", "date_invention" => 2035, "ref_image" => "../../chaffy.png", "description" => "Les gens commencait a se rendre compte de la boucle infernale , il fallait une nouvelle plateforme", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 10, "nom_invention" => "le blouge (la couleur)", "date_invention" => 2036, "ref_image" => "../../chaffy.png", "description" => "amandine avait besoin d'une nouvelle couleur ", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 11, "nom_invention" => "le premier homme sur le soleil", "date_invention" => 2037, "ref_image" => "../../chaffy.png", "description" => "grace a une techologie de vaissaux spatiaux assisté par ia les chercheurs pif et paf on pu envoyer une fusée sur le soleil", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 11, "nom_invention" => "le premier homme mort trop pres du soleil ", "date_invention" => 2037, "ref_image" => "../../chaffy.png", "description" => "l'homme dans la fusée sur le soleil n'était pas fait du meme materiel que la fusée...", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 12, "nom_invention" => "premiere base civiles sur la lune", "date_invention" => 2038, "ref_image" => "../../chaffy.png", "description" => "mais vu qu'on peut aller sur le soleil il est beaucoup plus simple d'aller sur la lune", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 13, "nom_invention" => "1er livre de developpement personel pour ia", "date_invention" => 2039, "ref_image" => "../../chaffy.png", "description" => "maintenant qu'elles ont pris une place a part dans la société elles ont aussi besoin de protéger leur santé mentale ", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 14, "nom_invention" => "linux 3 (oui on force)", "date_invention" => 2040, "ref_image" => "../../chaffy.png", "description" => "ya pas grand chose juste un mec qui a mis un skin a ubuntu et l'a apellé linux 3", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 15, "nom_invention" => "titanfall 3", "date_invention" => 2041, "ref_image" => "../../chaffy.png", "description" => "un gars trop fan de titanfall 2 a passé 25 ans a développer titanfall 3 , résultat 67 ventes , le plus gros flop de la semaine", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 16, "nom_invention" => "nerve gear", "date_invention" => 2042, "ref_image" => "../../chaffy.png", "description" => "le futur du jeux vidéo , pas de piège cette fois ci vous pourrez vous déconnecter quant vous voulez .", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 17, "nom_invention" => "livraison de bébé a domicile", "date_invention" => 2043, "ref_image" => "../../chaffy.png", "description" => "pour les gens qui veulent des enfant mais qui ont un trop gros rab de capote capcode", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 18, "nom_invention" => "l'humain pour les nuls", "date_invention" => 2044, "ref_image" => "../../chaffy.png", "description" => "l'ia a besoin de l'ia pour nous comprendre donc une maison d'édition veut les aider", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 19, "nom_invention" => "potion de soin", "date_invention" => 2045, "ref_image" => "../../chaffy.png", "description" => "pour remplacer les medecins et l'hopital l'ia a créé une potion de soin pouvant tout soigner (détruisant plein d'emploi dans la santé et la recherche) ", "createur" => NULL, "validee" = true]);
            
            
            DB::table("inventions")->insert(["id" => 20, "nom_invention" => "balatro 2", "date_invention" => 2046, "ref_image" => "../../chaffy.png", "description" => "juste trop bien comme jeu", "createur" => NULL, "validee" = true]);

        }
>>>>>>> seeder
}
