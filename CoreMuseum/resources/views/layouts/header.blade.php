<header class="w-full shrink-0 z-50 text-custom-font border-b bg-custom-bg-one border-b-custom-bg-one">
    <div x-data="{ count: 0 }" class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-6 sm:px-6">

        {{-- Logo + titre --}}
        <a x-on:click="count++" class="size-14 flex items-center gap-4 ">
            <img src="{{ asset('images/logo.png') }}" alt="Logo du Musée Incrémental"
                class="h-15 w-30 object-contain mask-radial-farthest-corner">
            <h1 class="text-lg font-semibold tracking-tight  sm:text-xl">
                Musée Incrémental
            </h1>
            <span class="text-lg font-semibold" x-show="count != 0" x-text="count"></span>
        </a>

        {{-- Navigation + bouton --}}
        <div class="flex items-center gap-2 sm:gap-6">
            <nav class="flex items-center gap-1">
                <a {{-- href="{{ route('view_accueil') }}" --}}
                    class="rounded-md px-8 py-4 text-sm font-medium transition hover:bg-custom-bg-two: hover:bg-custom-accent-one">
                    Accueil
                </a>
            </nav>
            <br>
            <br>

            <button type="button"
                class="rounded-full bg-custom-font: px-8 py-4 text-sm font-medium text-custom-font shadow-sm transition hover:bg-custom-accent-two focus:outline-none focus-visible:ring-2 focus-visible:ring-stone-900 focus-visible:ring-offset-2">
                Notre équipe
            </button>
        </div>

    </div>
</header>
