<p align="center"><img alt="logo du musée incrémental" width=400 src="CoreMuseum/public/icone_site_nuit_info_v2.png"></p>

# MUSEE INCREMENTAL

> *Un projet de galerie d'inventions fictives, développées dans un futur proche.*

---
## Présentation du projet

**Musée incrémental** est un projet de groupe réalisé lors de la nuit de l'info 2026. Nous avons choisi le sujet 2026 (3 sujets étaient proposés), qui imposait de développer le site internet d'un musée fictif. Les oeuvres exposées dans ce musée sont des inventions produites par l'homme entre 2026 et 2046.<br>
<br>
Le site est visitable ici : <a href="https://fatigueincremental.alwaysdata.net/">MUSEE INCREMENTAL</a>

| Contraites             |                                                                                    |
|------------------------|------------------------------------------------------------------------------------|
| Durée de développement | une nuit, du 03/12/2026 à 18h au 04/12/2026 à 7h            |
| Taille de l'équipe : 9 | <a href="https://github.com/Zeyn-n">Matéo</a> <br>   <a href="https://github.com/Leo-Galien">Léo</a> <br>       <a href="https://github.com/Thalioukill">Thalia</a> <br>       <a href="https://github.com/Amandine-Miranda">Amandine</a> <br>   <a href="https://github.com/Guyomeuh">Guillaume</a> <br>   <a href="https://github.com/oscaritocacarino">Oscar</a> <br>     <a href="https://github.com/Romain-Pampagnin">Romain</a> <br>    <a href="https://github.com/chevreuil30">Armand</a> <br>    |
| Technologies utilisées | langage : PHP, Laravel, HTML, Tailwind CSS,  <br>outils : GitHub                                  |


## Fonctionnalités développées

Le choix des fonctionnalités à développer était totalement libre.

### Frise chronologique

<p align="center"><img alt="" src=""></p>

Nous avons fait le choix de présenter les inventions sur une frise chronologique allant de 2026 à 2046.<br>
Un panneau latéral permet de filtrer les inventions affichées sur la frise par thème (ex: médecine, espace, littérature...). 

### Compte utilisateur

Les visiteurs ont la possibilité de consulter la frise disponible sur la page d'accueil.<br>
Ils peuvent aussi créer un compte utilisateur pour ensuite ajouter des inventions à la base de données.<br>
<details>
<summary>Formulaire de création de compte</summary>
<p align="center"><img alt="" src=""></p>
</details>
<br>
Nous avons choisi de ne pas stocker d'adresse email, au vu du contenu et de l'objectif du site. Un utilisateur est simplement représenté par un identifiant et un mot de passe.<br>
Une fois le compte créé, chaque utilisateur doit être approuvé par un autre utilisateur disposant du statut d'admin.
Dès la création du compte, chaque utilisateur a accès à une page "mon compte", qui lui permet de consulter le statut de son compte (en cours d'acceptation, validé, en cours de suppression).<br>
Une fois le compte validé, l'utilisateur peut ajouter des inventions à la base de donnée et suivre la liste de ses inventions en attente de validation.<br>
<details>
<summary>Page "mon compte"</summary>
<p align="center"><img alt="" src=""></p>
</details>

### Inventions

Une invention regroupe un titre, une description, une date de découverte, une image la représentant et un ou plusieurs thèmes.<br>
Lorsqu'un utilisateur ajoute une invention, elle doit être validée par un autre utilisateur disposant du statut d'admin. Une fois validée, elle est affichée sur la frise.
<details>
<summary>Détails d'une invention</summary>
<p align="center"><img alt="" src=""></p>
</details>

### Panel administrateur

Un utilisateur disposant du statut d'administrateur dispose (en plus des options classique d'ajout d'invention, de consultations des informations du compte) d'un panel administrateur comportant plusieurs onglets.
- listing des utilisateurs en cours de validation
- listing des inventions en cours de validation
- liste des inventions validées avec possibilité de supprimer des inventions
- listing des thèmes disponibles avec possibilité d'ajout de nouveaux thèmes

### (fonctionnalité cachée) Clicker incrémental

Cliquer sur le logo et le nom du site dans le header déclenche un jeu clicker.<br>
Des fonctionnalités d'automatisation sont disponibles mais nous n'en dirons pas plus ici....<br>
<details>
<summary>Spoiler</summary>
<p align="center"><img alt="" src=""></p>
</details>
<br>

### Mini-jeu : pinguin volant

Ces volatiles ne sont pas censés voler !<br>
Un bouton discret en bas à gauche de l'écran principal lance un simili Flappy Bird. Atteindre la fin de la frise déclenche une récompense.

---
## Défis

Nous avons souscrit à 5 défis proposés par des entreprises partenaires de la nuit de l'info 2026.<br>
Ces défis sont visibles sur une page accessible par le footer.


---
## Architecture du projet

```
fatigue_inc-mentale/
├── .github/
│   └── workflows/
│       └── deploy.yml                  # Déploiement automatique (CI/CD)
├── README.md
└── CoreMuseum/                         # Application Laravel
    ├── app/
    │   ├── Http/
    │   │   ├── Controllers/
    │   │   │   ├── AchievementController.php
    │   │   │   ├── AdminController.php
    │   │   │   ├── InventionController.php
    │   │   │   ├── MyuserController.php
    │   │   │   └── ThemeController.php
    │   │   └── Requests/
    │   │       └── StoreInventionRequest.php
    │   ├── Models/
    │   │   ├── Achievement.php
    │   │   ├── Invention.php
    │   │   ├── Myuser.php
    │   │   └── Theme.php
    │   ├── Policies/
    │   │   └── InventionPolicy.php
    │   ├── Providers/
    │   │   └── AppServiceProvider.php
    │   └── StatutCompte.php            # Enum : statut d'un compte utilisateur
    ├── config/                         # Configuration Laravel
    ├── database/
    │   ├── factories/                  # Génération de données de test
    │   ├── migrations/                 # Schéma de la BDD (users, inventions, themes, achievements…)
    │   ├── seeders/                    # Données initiales (inventions, thèmes, succès…)
    │   └── database.sqlite
    ├── public/
    │   ├── img/                        # Illustrations des inventions et logos partenaires
    │   └── index.php
    ├── resources/
    │   ├── css/app.css                 # Tailwind CSS
    │   ├── js/app.js
    │   └── views/
    │       ├── components/
    │       │   ├── achievements.blade.php
    │       │   ├── admin-panel.blade.php
    │       │   ├── auth-modal.blade.php
    │       │   ├── contactpicture.blade.php
    │       │   ├── frise-invention.blade.php
    │       │   └── theme-filter.blade.php
    │       ├── invention/
    │       │   ├── exemple.blade.php
    │       │   └── roulette.blade.php
    │       ├── layouts/
    │       │   ├── header.blade.php
    │       │   ├── footer.blade.php
    │       │   └── main_layout.blade.php
    │       ├── templates/
    │       │   ├── base.blade.php
    │       │   └── invention.blade.php
    │       ├── home.blade.php          # Page d'accueil (frise chronologique)
    │       ├── account.blade.php       # Page "mon compte"
    │       ├── defis.blade.php
    │       ├── contact.blade.php
    │       ├── mentions.blade.php
    │       └── confidential.blade.php
    ├── routes/
    │   ├── web.php                     # Routes de l'application
    │   └── console.php
    ├── tests/                          # Tests Pest
    │   ├── Feature/
    │   └── Unit/
    ├── composer.json
    ├── package.json
    └── vite.config.js
```


---
## Limites et axes d'amélioration

### Fonctions non implémentées

---
## Retour d'expérience


---
## Crédits et licence

- nuit de l'info 2026 : sujets
- logos des entreprises partenaires : CGI, Flaktgroup, KPS, Litha, Axopen

Distribué sous licence MIT. Voir le fichier LICENCE pour plus d'informations.

© 2026 FATIGUE INCREMENTALE
