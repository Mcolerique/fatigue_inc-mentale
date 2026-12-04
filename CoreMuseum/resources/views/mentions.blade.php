@extends('templates.base')
 
@section('body')
    <header class="mx-auto max-w-4xl px-4 py-8">
        <h1 class="defi-h1">Mentions légales</h1>
    </header>
 
    <section class="mx-auto max-w-4xl px-4 py-8 border-2 rounded-sm border-white text-white">
 
        <h2 class="text-xl font-bold mb-2">Éditeur du site</h2>
        <p class="mb-6">
            Ce site est édité par l'équipe [NOM DE VOTRE ÉQUIPE], dans le cadre de la Nuit de l'Info [ANNÉE],
            avec le soutien de [VOTRE IUT / UNIVERSITÉ].<br>
            Adresse : [ADRESSE POSTALE]<br>
            Contact : [ADRESSE E-MAIL]
        </p>
 
        <h2 class="text-xl font-bold mb-2">Directeur de la publication</h2>
        <p class="mb-6">
            [PRÉNOM NOM], membre de l'équipe [NOM DE VOTRE ÉQUIPE].
        </p>
 
        <h2 class="text-xl font-bold mb-2">Hébergeur</h2>
        <p class="mb-6">
            Le site est hébergé par [NOM DE L'HÉBERGEUR].<br>
            Adresse : [ADRESSE DE L'HÉBERGEUR]<br>
            Téléphone : [NUMÉRO DE TÉLÉPHONE]
        </p>
 
        <h2 class="text-xl font-bold mb-2">Propriété intellectuelle</h2>
        <p class="mb-3">
            Le code et les textes de ce site ont été réalisés par l'équipe [NOM DE VOTRE ÉQUIPE].
        </p>
        <p class="mb-6">
            Les logos des partenaires (CGI, Axopen, FlaktGroup, KPS, Litha) appartiennent à leurs propriétaires
            respectifs et sont utilisés uniquement pour présenter les défis de la Nuit de l'Info.
            L'image du pingouin provient de [SOURCE ET LICENCE DE L'IMAGE].
        </p>
 
        <h2 class="text-xl font-bold mb-2">Crédits</h2>
        <p class="mb-6">
            Ce site a été réalisé avec Laravel et Tailwind CSS. [AJOUTEZ ICI LES AUTRES IMAGES, POLICES OU
            BIBLIOTHÈQUES UTILISÉES.]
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
 
