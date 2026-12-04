@props(['themes', 'selectedThemeIds' => []])

{{--
    Panneau semi-transparent de filtre par thèmes, en bas à droite de la frise.
    Réduit par défaut ; reste ouvert après un filtrage (présence de ?filtre).
    Chaque case cochée/décochée renvoie le formulaire : la frise est recalculée côté serveur
    (l'alternance haut/bas des images reste ainsi correcte).
    Le champ caché "filtre" permet de distinguer "aucun thème coché" de "pas de filtre".
--}}
<form method="GET" action="{{ route('invention_accueil') }}"
    x-data="{ open: @js(request()->has('filtre')) }"
    x-on:change="$el.requestSubmit()"
    aria-label="Filtrer la frise par thèmes"
    class="absolute bottom-4 right-4 z-20 w-60 rounded-xl border border-custom-accent-two/60 bg-custom-bg-one/60 p-4 text-custom-font shadow-lg backdrop-blur-sm">
    <input type="hidden" name="filtre" value="1">

    <div class="flex items-center justify-between gap-2">
        <h2 class="font-semibold">Thèmes</h2>
        <button type="button" x-on:click="open = !open" x-bind:aria-expanded="open"
            class="rounded-md px-2 py-1 text-xs transition hover:bg-custom-accent-one hover:text-custom-bg-two">
            <span x-text="open ? 'Réduire' : 'Afficher'">Afficher</span>
        </button>
    </div>

    <div x-show="open" x-cloak class="mt-3 flex flex-col gap-3">
        <div class="flex max-h-56 flex-col gap-2 overflow-y-auto pr-1">
            @foreach ($themes as $theme)
                <label class="flex cursor-pointer items-center gap-2 text-sm">
                    <input type="checkbox" name="themes[]" value="{{ $theme->id }}"
                        @checked(in_array($theme->id, $selectedThemeIds, true))
                        class="size-4 accent-custom-accent-one">
                    {{ ucfirst($theme->nom) }}
                </label>
            @endforeach
        </div>

        <div class="flex justify-between gap-2 text-xs">
            <a href="{{ route('invention_accueil') }}"
                class="rounded-md px-2 py-1 transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                Tout cocher
            </a>
            <button type="button"
                x-on:click="$root.querySelectorAll('input[type=checkbox]').forEach((box) => box.checked = false); $root.requestSubmit()"
                class="rounded-md px-2 py-1 transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                Tout décocher
            </button>
        </div>

        <noscript>
            <button type="submit" class="w-full rounded-md bg-custom-accent-two py-1 text-sm">Filtrer</button>
        </noscript>
    </div>
</form>
