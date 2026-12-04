@extends('templates.base')

@section('title', 'Mentions')

@section('body')
    <header class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="defi-h1">Mentions légales</h1>
    </header>

    <section class="mx-auto max-w-4xl px-4 py-8 border-2 rounded-sm border-white text-white">

        <h2 class="text-xl font-bold mb-2">Fatigue Incrémentale</h2>
        <p class="mb-6">
            Ce site est édité par l'équipe FATIGUE INCREMENTALE, dans le cadre de la Nuit de l'Info 2026,
            avec le soutien de L'IUT Robert Schumann.<br>
            Adresse : 1 rue de Neuvic 67000 Strasbourg <br>
            Contact : guillaume.niederlander@etu.unistra.fr
        </p>

        <h2 class="text-xl font-bold mb-2">Directeur de la publication</h2>
        <p class="mb-6">
            membre de l'équipe Fatigue Incrémentale.
        </p>

        <h2 class="text-xl font-bold mb-2">Hébergeur</h2>
        <p class="mb-6">
            Le site est hébergé par Guillaume.<br>
            Adresse : chez Guillaume<br>
        </p>

        <h2 class="text-xl font-bold mb-2">Propriété intellectuelle</h2>
        <p class="mb-3">
            Le code et les textes de ce site ont été réalisés par l'équipe FATIGUE INCREMENTALE.
        </p>
        <p class="mb-6">
            Les logos des partenaires (CGI, Axopen, FlaktGroup, KPS, Litha) appartiennent à leurs propriétaires
            respectifs et sont utilisés uniquement pour présenter les défis de la Nuit de l'Info.
        </p>

        <h2 class="text-xl font-bold mb-2">Crédits</h2>
        <p class="mb-6">
            Ce site a été réalisé avec Laravel et Tailwind CSS (et beaucoup de Claude IA à partir de 1h du matin).
        </p>

        <h2 class="text-xl font-bold mb-2">Responsabilité</h2>
        <p class="mb-6">
            Le contenu de ce site est fourni à titre informatif. L'équipe n'est pas responsable du contenu des
            sites externes vers lesquels il propose des liens, notamment
            <a href="https://nuitdelinfo.com" class="defi-link">nuitdelinfo.com</a>.
        </p>

        <h2 class="text-xl font-bold mb-2">Données personnelles</h2>
        <p>
            Les informations sur la collecte et l'utilisation de vos données sont détaillées dans la page
            <a href="{{ url('/confidentialite') }}" class="defi-link">Confidentialité</a>.
        </p>

    </section>
@endsection
