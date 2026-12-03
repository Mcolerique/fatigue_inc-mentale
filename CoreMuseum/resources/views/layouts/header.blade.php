<header class="sticky text-white top-0 z-50 border-b bg-custom-bg backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">

        {{-- Logo + titre --}}
        <a href="/" class="flex items-center gap-3 transition hover:opacity-80">
            <img src="{{ asset('images/logo.png') }}" alt="Logo du Musée Incrémental" class="h-10 w-10 object-contain mask-radial-farthest-corner">
            <h1 class="text-lg font-semibold tracking-tight  sm:text-xl">
                Musée Incrémental
            </h1>
        </a>

        {{-- Navigation + bouton --}}
        <div class="flex items-center gap-2 sm:gap-6">
            <nav class="flex items-center gap-1">
                <a {{-- href="{{ route('view_accueil') }}" --}}
                   class="rounded-md px-3 py-2 text-sm font-medium transition hover:bg-stone-100 hover:text-stone-900">
                    Accueil
                </a>
            </nav>

            <button type="button" class="rounded-full bg-stone-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-stone-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-stone-900 focus-visible:ring-offset-2">
                Notre équipe
            </button>
        </div>

    </div>
</header>
 