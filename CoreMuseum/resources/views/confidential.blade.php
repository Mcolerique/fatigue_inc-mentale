@extends('templates.base')

@section('title', 'Confidentialité')

@section('body')

    <header class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="defi-h1">Politique de confidentialité</h1>
    </header>

    <section class="mx-auto max-w-4xl px-4 py-8 border-2 rounded-sm border-white text-white">

        <h2 class="text-xl font-bold mb-2">Responsable du traitement</h2>
        <p class="mb-6">
            Les données collectées sur ce site sont gérées par l'équipe Fatigue Incrémentale.<br>
            Contact : guillaume.niederlander@etu.unistra.fr
        </p>

        <h2 class="text-xl font-bold mb-2">Données collectées</h2>
        <p class="mb-3">
            Pour créer un compte et ajouter des inventions au musée, nous collectons :
        </p>
        <ul class="list-disc ml-6 mb-6">
            <li>votre nom ou pseudo : tkt;</li>
            <li>votre adresse e-mail : on la collecte pas;</li>
            <li>votre mot de passe, enregistré sous forme chiffrée (nous ne pouvons pas le lire) ;</li>
            <li>le statut de votre compte (en attente, en pause, validé, rejeté, en cours de suppression) ;</li>
            <li>les inventions que vous ajoutez au musée.</li>
        </ul>

        <h2 class="text-xl font-bold mb-2">Pourquoi nous les collectons</h2>
        <p class="mb-6">
            Ces données servent uniquement à gérer votre compte, à valider votre inscription manuellement
            et à vous permettre de publier des inventions. Elles ne sont ni vendues ni utilisées à des fins
            publicitaires.
        </p>

        <h2 class="text-xl font-bold mb-2">Cookies</h2>
        <p class="mb-6">
            Le site utilise uniquement les cookies nécessaires à son fonctionnement, comme celui de session,
            qui permet de rester connecté.
        </p>

        <h2 class="text-xl font-bold mb-2">Durée de conservation</h2>
        <p class="mb-6">
            Vos données sont conservées tant que votre compte existe. Depuis « Mon compte », vous pouvez
            programmer la fermeture de votre compte en choisissant une durée de conservation : standard
            (30 jours) ou longue (365 jours). Pendant ce délai, le compte passe au statut « en cours de
            suppression » et vous pouvez annuler la fermeture. Un rappel vous est affiché 7 jours avant
            l'échéance, puis le compte et vos données personnelles sont définitivement supprimés. Vos
            inventions déjà publiées restent au musée, sans être rattachées à votre identifiant.
        </p>

        <h2 class="text-xl font-bold mb-2">Vos droits</h2>
        <p class="mb-6">
            Conformément au RGPD, vous pouvez demander l'accès à vos données, leur correction, leur suppression
            ou limiter leur utilisation. Pour cela, écrivez-nous à contact@gmail.com. Vous pouvez aussi déposer
            une réclamation auprès de la CNIL (<a href="https://www.cnil.fr" class="defi-link">cnil.fr</a>).
        </p>

        <h2 class="text-xl font-bold mb-2">Hébergement des données</h2>
        <p>
            Les données sont hébergées par Guillaume, dont les coordonnées figurent dans les
            <a href="{{ url('/mentions-legales') }}" class="defi-link">mentions légales</a>.
        </p>

    </section>
@endsection
