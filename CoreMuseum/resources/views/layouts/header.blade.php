<header class="w-full shrink-0 z-50 text-custom-font border-b bg-custom-bg-one border-b-custom-bg-one">
    {{-- Le compteur est lu dans le localStorage au chargement et réécrit à chaque changement :
         il survit donc au changement de page. Clé utilisée : "compteur".
         - "compteur-set"     (reçu)  : une autre partie de la page (la roulette) change le score.
         - "compteur-changed" (émis)  : le score a changé, la page peut mettre son affichage à jour. --}}
    <div x-data="{ count: Number(localStorage.getItem('compteur')) || 0 }"
         x-init="$watch('count', value => { localStorage.setItem('compteur', value); $dispatch('compteur-changed', value); })"
         x-on:compteur-set.window="count = Number($event.detail) || 0"
         class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-6 sm:px-6">

        {{-- Logo + titre --}}
        <a x-on:click="count++" class="size-14 flex items-center gap-4 ">
            <img src="{{ asset('img/logo.png') }}" alt="Logo du Musée Incrémental"
                class="h-15 w-30 object-contain mask-radial-farthest-corner">
            <h1 class="text-lg font-semibold tracking-tight  sm:text-xl">
                Musée Incrémental
            </h1>
            <span class="text-lg font-semibold" x-show="count != 0" x-text="count"></span>
        </a>

        {{-- Navigation + bouton --}}
        <div class="flex items-center gap-2 sm:gap-6">
            <nav class="flex items-center gap-1">
                <a href="{{ route('invention_accueil') }}"
                    class="font-semibold rounded-md px-4 py-4 text-sm transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                    Accueil
                </a>

                @guest
                    <button type="button" x-on:click="$dispatch('open-auth', 'login')"
                        class="font-semibold rounded-md px-4 py-4 text-sm transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                        Connexion
                    </button>
                @endguest

                @auth
                    <a href="{{ route('account') }}"
                        class="font-semibold rounded-md px-4 py-4 text-sm transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                        Mon compte
                    </a>
                @endauth

            </nav>
        </div>

    </div>
</header>