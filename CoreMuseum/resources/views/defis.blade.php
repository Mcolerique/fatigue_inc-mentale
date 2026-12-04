@extends('templates.base')


@section('body')
    <header class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="defi-h1">Défis choisis par l'équipe</h1>
    </header>

    <section class="mx-auto max-w-4xl px-4 py-8 border-2 rounded-sm border-white text-white">

        <div class="flex items-center m-2">
            <img
                src="{{ url('/img/cgi_logo.png') }}"
                alt="CGI logo"
                class="relative inline-block object-cover object-center w-12 h-12 rounded-lg"/>
            <div class="flex flex-col ml-3" >
                <strong>Défi 1 : </strong>
                <span>All in sur l'expérience utilisateur</span>
            </div>
        </div>

        <a href="https://nuitdelinfo.com/defis/01a231bc-3fea-7c6d-a36e-69908c2c7d69" class="defi-link">Détails du défi</a>

        <details class="[interpolate-size:allow-keywords]
                details-content:h-0
                details-content:overflow-hidden
                details-content:transition-all
                details-content:transition-discrete
                details-content:duration-400
                open:details-content:h-auto">
            <summary class="defi-summary">Notre implémentation</summary>
            <p>
                detail() : vérifie validee ou le rôle admin en session via abort_unless(..., 403) avant de rendre invention.exemple.
    roulette() : requête Eloquent (where('validee', true)), calcule l'angle par segment (360 / $count), attribue une palette cyclique en évitant la collision premier/dernier quartier, tire l'index gagnant avec random_int(), calcule la rotation finale (6 tours + offset ±35 %) et passe la configuration des multiplicateurs ([0.5, 1, 2]) à la vue.
    roulette.blade.php :
    Rendu visuel : conic-gradient généré côté serveur, rotation pilotée par --angle et transition CSS de 6000ms déclenchée via group-has-[input:checked] sur un input type="radio" caché.
    Logique Alpine (Alpine.data('roulette')) : échange circulaire des coefficients dans setMult() pour conserver la distribution fixe, débit immédiat de stake et gel de locked dans launch(), puis setTimeout(..., 6000) qui appelle finish() pour créditer floor(stake * m * mult) et synchroniser le score via l'événement compteur-set.
    header (Blade + Alpine) :
    État et persistance : usineHeader() lit/écrit compteur, usines_musee et rebirths_musee dans sessionStorage, observe count avec $watch() et diffuse compteur-changed et rebirth-changed.
    Boucle et montée en puissance : setInterval à 1000 ms ajoute prodPerSec() (somme des unités × gain × 0.5 × 1.2^rebirths) ; getCost() applique floor(baseCost * 1.15^qty) ; doRebirth() exige 10^9, réinitialise count et owned, incrémente rebirths et rehausse le multiplicateur global de 1.2×.

            </p>
        </details>

        <br>

        
        <div class="flex items-center m-2">
            <img
                src="{{ url('/img/axopen_logo.png') }}"
                alt="Axopen logo"
                class="relative inline-block object-cover object-center w-12 h-12 rounded-lg"/>
            <div class="flex flex-col ml-3" >
                <strong>Défi 2 : </strong>
                <span>Débranchez le serveur!</span>
            </div>
        </div>

        <a href="https://nuitdelinfo.com/defis/01a1ef0c-f62a-700e-ba82-d70f0da6c70f" class="defi-link">Détails du défi</a>

        <details>
           <summary class="defi-summary">Notre implémentation</summary>
            <p>On s'est incrits car le defi nous interessait. 
                Cependant on a pas trouvé de moyen "naturel" de l'implementer sur notre site donc on a abandonné.
            </p>
        </details>

        <br>

        <div class="flex items-center m-2">
            <img
                src="{{ url('/img/flaktgroup_logo.jpg') }}"
                alt="FlaktGroup logo"
                class="relative inline-block object-cover object-center w-12 h-12 rounded-lg"/>
            <div class="flex flex-col ml-3" >
                <strong>Défi 3 : </strong>
                <span>Jour 1 → Dernier jour</span>
            </div>
        </div>

        <a href="https://nuitdelinfo.com/defis/01a22cb7-8fff-70d1-80b1-32f1b9d8f2d3" class="defi-link">Détails du défi</a>

        <details>
            <summary class="defi-summary">Notre implémentation</summary>
            <p>Pour intégrer de nouvelles inventions à la frise chronologique (et donc au musée), il est nécessaire de créer
                un compte.
                La création de compte est validée manuellement par un administrateur. Chaque compte utilisateur a un statut
                parmi une énumération : en attente, en pause, validé, rejeté, en cours de suppression, le tout en fonction de l'acceptation ou non 
                par un administrateur.
                Par défaut, à la création du compte, le statut est "en attente". Une fois le statut à "validé", l'utilisateur peut ajouter des inventions 
                au musée.
                Avec tab et les fleches directionelles le systeme de gestion de comptes est utilisable au clavier seul.
                On a implémenté le systeme de compte en utilistant le systeme view,Middleware,Models,Controllers et migrations de laravel, 
                simplement car on étais a l'aise avec ce framework .
            </p>
            <p class="mt-2">
                Le départ est programmé plutôt qu'immédiat : depuis « Mon compte », l'utilisateur choisit une durée de
                conservation (standard : 30 jours, longue : 365 jours) et confirme avec son mot de passe. Le compte passe
                « en cours de suppression » avec une date d'échéance visible, et la fermeture reste annulable jusque-là.
                Une tâche planifiée chaque jour envoie un rappel 7 jours avant l'échéance, au titulaire comme aux
                administrateurs, qui suivent toutes les fermetures dans un onglet dédié. Un compte n'est jamais supprimé
                sans avoir reçu ce rappel. Comme nous ne collectons pas d'email, les rappels s'affichent dans l'application.
                À l'échéance, le compte est supprimé ; ses inventions publiées restent au musée sans auteur.
            </p>
        </details>

        <br>

        <div class="flex items-center m-2">
            <img
                src="{{ url('/img/kps_logo.png') }}"
                alt="KPS logo"
                class="relative inline-block object-cover object-center w-12 h-12 rounded-lg"/>
            <div class="flex flex-col ml-3" >
                <strong>Défi 4 : </strong>
                <span>Le pingouin prend la page !</span>
            </div>
        </div>

        <a href="https://nuitdelinfo.com/defis/01a23610-d89d-7a23-9c3b-57ec4a00a326" class="defi-link">Détails du défi</a>

        <details>
            <summary class="defi-summary">Notre implémentation</summary>
            <p>Le jeu se joue directement sur la page d'accueil, au cœur du musée : la frise chronologique devient
                un niveau de « Flappy Pingu ». Le bouton « 🎮 Jouer » apparaît dès que le visiteur a marqué son premier
                point en cliquant sur le titre du musée. Pingu, la mascotte de KPS, s'envole alors depuis le début de
                la frise : il avance tout seul, retombe avec la gravité, et chaque appui sur une touche (espace, Entrée,
                flèches…) lui fait battre des ailes.
            </p>
            <p class="mt-2">
                Aucun élément n'a été dessiné pour le jeu : ce sont les éléments HTML de la page qui sont détournés.
                Les cartes des inventions, qui sont d'habitude des boutons ouvrant une popup, deviennent les obstacles.
                Au lancement, elles se décalent au hasard vers le haut ou le bas grâce à une variable CSS animée, et les
                collisions sont calculées directement sur leur position réelle à l'écran (getBoundingClientRect).
                Le conteneur qui fait défiler la frise sert de caméra et suit Pingu, le haut de la page fait office de
                plafond, et le vide sous la frise fait perdre la partie. Le compteur du header devient l'enjeu de la
                partie : arriver au bout de la frise multiplie le score par 5, tomber ou percuter une invention le divise
                par 2.
            </p>
            <p class="mt-2">
                Percuter une invention n'est pas qu'un échec : une seconde plus tard, sa page s'ouvre, l'obstacle devient
                une porte vers le musée. Gagner une partie débloque aussi l'achievement « Les pingouins volent ». Le jeu
                est écrit avec Alpine.js : une boucle requestAnimationFrame gère la physique (gravité, impulsion,
                vitesse maximale de chute), avec une zone de collision un peu plus petite que Pingu pour rester juste.
            </p>
        </details>

        <br>

        <div class="flex items-center m-2">
            <img
                src="{{ url('/img/litha_logo.jpg') }}"
                alt="Litha logo"
                class="relative inline-block object-cover object-center w-12 h-12 rounded-lg"/>
            <div class="flex flex-col ml-3" >
                <strong>Défi 5 : </strong>
                <span>Litha Coffee Loading – Faites couler le café, pas les performances !</span>
            </div>
        </div>

        <a href="https://nuitdelinfo.com/defis/01a22be3-cb75-733d-846a-5edcdaae6cfa" class="defi-link">Détails du défi</a>

        <details>
            <summary class="defi-summary">Notre implémentation</summary>
            <p>Les temps de chargement entre les pages (page 'mon compte', 'administration', etc) déclenchent l'animation de
                la machine à café. On a abandonné quand on a réalisé qu'il fallais faire un packet npm.
            </p>
        </details>
        

    </section>
@endsection
