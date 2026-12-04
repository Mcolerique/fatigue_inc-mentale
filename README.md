<p align="center"><img alt="logo du musée incrémental" src="public/icone_site_nuit_info_v2.png"></p>

# ASCIIPTION

> *Un projet (très) inspiré du jeu de cartes au tour par tour Inscryption, réalisé en Java.*

---
## Présentation du projet

**Musée incrémental** est un projet de groupe réalisé lors de la nuit de l'info 2026 , ce projet consiste a créer un musée réunissant les inventions de 2026 à 2046 . <br>


| Contraites             |                                                                                    |
|------------------------|------------------------------------------------------------------------------------|
| Durée de développement | 1 Nuit, du 03/12/2026 à 18h au 04/12/2026 à 7h            |
| Taille de l'équipe : 9 | <a href="https://github.com/Zeyn-n">Matéo</a> <br>   <a href="https://github.com/Leo-Galien">Léo</a> <br>       <a href="https://github.com/Thalioukill">Thalia</a> <br>       <a href="https://github.com/Amandine-Miranda">Amandine</a> <br>   <a href="https://github.com/Guyomeuh">Guillaume</a> <br>   <a href="https://github.com/oscaritocacarino">Oscar</a> <br>     <a href="https://github.com/Romain-Pampagnin">Romain</a> <br>    <a href="https://github.com/chevreuil30">Armand</a> <br>    |
| Technologies utilisées | langage : PHP, Laravel, HTML, Tailwind CSS,  <br>outils : GitHub                                  |


## Cahier des charges : fonctionnalités


### Plateau

<p align="center"><img alt="affichage console du plateau de jeu" src="assets/screenshot_terrain_tour1.png"></p>

Le plateau est constitué de deux lignes de quatre emplacements de cartes. Le joueur place ses cartes sur la ligne du bas, l'adversaire (un bot scripté, donc sans aléatoire) les place sur la ligne du haut. Le bot dispose d'une ligne "prévisionnelle" où il joue ses cartes, et celles-ci rejoignent la ligne active au tour suivant, permettant au joueur d'adapter son jeu aux actions du bot.<br>
A droite du joueur se trouve sa pioche. Il commence avec 4 cartes en main et pioche une carte par tour jusqu'à épuisement de son deck.<br>
A gauche de la main du joueur se trouve son cimetière, qui comptabilise le nombre de créatures qu'il a perdues.<br>
A droite de la pioche, une balance représente l'écart de score entre le joueur et le bot. Le premier qui atteint un écart de 5 points en sa faveur remporte la partie.

### Animaux

Chaque carte dispose :

- d'un nombre de points d'attaque
- d'un nombre de points de vie
- d'un nombre de gouttes de sang (représente le nombre d'animaux de son plateau que le joueur ou le bot doit sacrifier pour pouvoir invoquer cette carte)
- d'un nombre d'os (représente le nombre d'animaux morts requis pour pouvoir invoquer cette carte)

Chacune des cartes peut apparaître en plusieurs exemplaires dans la pioche, dans la main et sur le plateau.

Nom | Attaque      | Points de vie  | Gouttes de sang  | Os | Volant ? | Pouvoir
-------- |---------|---------|---------|----------------|-----|-----------|
Chat |0  |1  | 1  | 0         | non | Nombreuses vies
Grizzly | 4| 6 | 3| 0 | non |
Coyote | 2 | 1 | 0 |4 | non |
Moineau | 1 | 2 | 1 | 0 | oui |
Corbeau |2 | 3| 2 | 0 | oui |
Ecureuil | 0 | 1 | 0 | 0 | non |
Hermine | 1 | 3 | 1 |0 | non |
Louveteau | 1| 1 | 1 |0  | non | Croissance
Loup |3 | 2 | 2 |0  | non |
Punaise | 1 | 2 | 0 | 2 | non |Puant
Elan |2 | 4 | 2 | 0 | non | Coureur
Vipère | 1 |1| 2 | 0 | non | Contact mortel
Porc-épic | 1 | 2| 1 | 0 | non | Piques pointues

Certaines cartes disposent de pouvoirs :
- Nombreuses vies :  la carte reste sur le plateau si elle est sacrifiée (ne peut être sacrifiée qu'une fois)
- Croissance : l'animal se transforme en loup au tour suivant (reste sur le même emplacement)
- Puant : réduit de 1 l'attaque de la carte lui faisant face
- Coureur : après avoir attaqué, la carte se déplace d'un emplacement vers la droite. Si l'emplacement vers la droite est bloqué, la carte se déplace vers la gauche. Si les emplacements vers la gauche et la droite sont bloqués, la carte ne se déplace pas
- Contact mortel : si la carte inflige des dégâts à une autre créature (donc pas à un obstacle), la créature blessée meurt 
- Piques pointues : lorsqu'elle est attaquée, la carte inflige 1 point de dégât à la carte attaquante

### Obstacles

Au début de la partie, 2 obstacles sont placés sur le terrain, occupant un emplacement de carte du joueur et un emplacement de carte de l'adversaire.<br>
Les obstacles disposent seulement de points de vie.<br>Ils protègent d'une attaque mais empêchent de poser une carte "animal" sur les emplacements qu'ils occupent. Il est cependant possible de détruire un obstacle en l'attaquant, comme une carte "animal" classique.

Nom | Points de vie      |
-------- |---------|
Rocher | 5         |     
Sapin | 3  |


### Déroulement d'un tour

1. l'adversaire indique quelles cartes il jouera au tour suivant (représentées par une ligne supplémentaire de 4 emplacements de cartes au-dessus du plateau)
2. le joueur pioche une carte et la place dans sa main
3. le joueur peut placer autant de cartes qu'il le souhaite depuis sa main sur le plateau, tant que les conditions d'invocation sont satisfaites et qu'il lui reste au moins un emplacement libre

<details>
<summary>Exemple de phase de pose</summary>
<p align="center"><img alt="phase de pose d'une carte animal (choix de la carte)" src="assets/screenshot_play1.png"></p>
<p align="center"><img alt="phase de pose d'une carte animal (choix de l'emplacement)" src="assets/screenshot_play2.png"></p>
</details>
<br>

4. les cartes "animal" du joueur attaquent. Si une carte fait face à la carte "animal" attaquante, elle subit des dégâts à hauteur des points de dégâts de la carte attaquante
5. si aucune carte ne fait face à une carte "animal" attaquante, les dégâts sont infligés directement au bot (les cartes "animal" volantes attaquent directement l'adversaire, même si une carte leur fait face)
6. les dégâts sont comptabilisés
7. les cartes annoncées par l'adversaire sont déplacées sur sa ligne active

<details>
<summary>Exemple : début du tour 1 et début du tour 2</summary>
Dans cet exemple, le joueur ne peut rien poser au premier tour (son deck étant mélangé aléatoirement).
<p align="center"><img alt="terrain au début du tour 1" src="assets/screenshot_terrain_tour1.png"></p>
<p align="center"><img alt="terrain au début du tour 2" src="assets/screenshot_terrain_tour2.png"></p>
</details>
<br>

8. l'adversaire peut alors annoncer les cartes de son tour suivant
9. les cartes "animal" de l'adversaire attaquent selon les mêmes modalités que celles du joueur

Le jeu passe ensuite au tour suivant et répète cette boucle jusqu'à ce que l'écart de score entre les deux joueurs soit de 5, ce qui met fin à la partie. Le jeu est constitué de 3 parties, qu'il faut gagner d'affilée.<br>
Ces 3 parties sont différentes les unes des autres :
- au début de la première partie, le deck du joueur contient 15 cartes, majoritairement des écureuils
- à la fin de la deuxième partie, un choix est donné au joueur. Deux nouvelles cartes lui sont proposées, et il doit en choisir une qui sera ajoutée à son deck.


### Pierre de sacrifice

Mécanique supplémentaire qui se déclenche à la fin de la deuxième partie. Après que le joueur a choisi une nouvelle carte et l'a intégrée à son deck, il doit choisir une carte à sacrifier, dont il récupérera le pouvoir (si la carte en possède un), et pourra l'ajouter à une carte "animal" de son deck.

---
## Organisation des classes

<details>
<summary>Diagramme des classes en UML</summary>
<p align="center"><img alt="diagramme uml de la SAE" src="assets/uml.jpg" width="900"></p>
</details>
<br>


---
## Installer le programme


Le jeu est resté au stade de projet et nous n'avons pas développé d'installateur. Il est néanmoins possible de l'exécuter via un IDE prenant en charge Java.<br>

- prérequis, installer IntelliJ IDEA : `https://www.jetbrains.com/idea/`
- version de Java requise : JDK 26
- cloner le dépôt dans un terminal : `git clone https://github.com/Romain-Pampagnin/Asciiption.git`
- ouvrir le projet avec IntelliJ
- exécuter le fichier `src/Main.java`

---
## Architecture du projet

```
.
├── ascii                               # dossier des images en ASCII pour les cartes (non utilisées)
│ ├── chat.txt
│ ├── corbeau.txt
│ ├── coyote.txt
│ ├── ecureuil.txt
│ ├── hermine.txt
│ ├── loup
│ ├── moineau.txt
│ └── punaise.txt
├── assets                              # ressources pour le README
│ ├── logo.png
│ ├── screenshot_play1.png
│ ├── screenshot_play2.png
│ ├── screenshot_terrain_tour1.png
│ ├── screenshot_terrain_tour2.png
│ └── uml.png
├── deps
│ ├── hamcrest-core-1.3.jar
│ └── junit-4.13.2.jar
├── out
├── project-inscryption.iml
├── README.md
├── src                                 
│ ├── Affichage                       # classes gérant l'affichage dans la console
│ │ ├── Display.java
│ │ └── TurnDialog.java
│ ├── Logique                         # classes implémentant la logique du jeu
│ │ ├── Board.java
│ │ ├── Bot.java
│ │ ├── CardFactory.java
│ │ ├── Card.java
│ │ ├── Deck.java
│ │ ├── Game.java
│ │ ├── Human.java
│ │ ├── Joueur.java
│ │ └── Round.java
│ └── Main.java
├── tests                               # tests unitaires
│ ├── BoardTest.java
│ ├── CardTest.java
│ ├── DisplayTest.java
│ ├── GameTest.java
│ └── JoueurTest.java
├── TODO.md
└── uml
    └── UML.puml                        # diagramme UML de la SAE

```


---
## Limites et axes d'amélioration

### Fonctions non implémentées
- ajout de carte dans le deck du joueur à la fin de la deuxième partie
- pierre de sacrifice
- pouvoir "Nombreuses vies"
- pouvoir "Coureur"


### Tests unitaires

Certaines fonctionnalités et méthodes n'ont pas été testées via des tests unitaires. Il nous a manqué du temps pour pouvoir écrire et mettre en place l'ensemble des tests nécessaires.

### Complétion du jeu et gestion du bot

Comme demandé dans le cahier des charges, les actions du bot sont scriptées, mais nous voulions un bot capable de fonctionner sans script, à l'aide de fonctions d'attribution de valeur aux cartes. Le bot chercherait toujours à maximiser la valeur totale des cartes sur son terrain, et chercherait à attaquer en priorité les emplacements en face desquels le joueur ne place aucune carte. Nous n'avons pas pu développer l'entièreté de cette fonctionnalité, bien que des fonctions aient été développées dans ce sens (`getBestCard()` et `getWorstCard()` pour évaluer la valeur d'une carte, par exemple).
<br>
En l'état, notre ébauche ne permet pas de jouer plusieurs parties d'affilée. Les actions scriptées du bot s'arrêtent à la fin du quatrième tour. Nous avons manqué de temps pour scripter plusieurs parties. Chacune d'elles devait comporter un nombre de tours suffisant pour être certain d'arriver à une victoire, une défaite ou un match nul.

---
## Retour d'expérience

Cette SAE a été pour moi une source de beaucoup de frustration, pour plusieurs raisons :
- le sujet était pensé pour ne pas pouvoir être complété à 100 %
- nous avions 2 autres SAE à mener en parallèle, en plus de nos révisions et partiels
- la gestion du temps et de la charge de travail n'a pas été satisfaisante au sein du binôme

Elle m'a cependant permis de mettre en pratique les bases de la programmation orientée objet, et de mieux comprendre ses concepts. <br>
A distance de la SAE, je constate que ma compréhension et mon implémentation de la POO ont bien évolué. Je suis beaucoup plus à l'aise et rigoureux dans ma structuration du code et l'attribution des responsabilités. Des concepts qui me paraissaient très théoriques et verbeux sont plus clairs à présent.<br>
Je dois encore porter une attention particulière à la gestion d'exceptions et au fait de prévoir suffisemment de tests unitaires.


---
## Crédits et licence

- IUT Robert Schuman, département informatique : encadrement, sujet, conseils
- Jeu original : Inscryption (Daniel Mullins Games)

Distribué sous licence MIT. Voir le fichier [LICENSE](https://github.com/Romain-Pampagnin/Asciiption/blob/HEAD/LICENSE) pour plus d'informations.

© 2026 Romain Pampagnin, Tom Schwartz
