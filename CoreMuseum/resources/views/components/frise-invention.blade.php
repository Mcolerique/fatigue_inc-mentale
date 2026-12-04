@props(['invention', 'above' => true])

{{--
    Image d'une invention sur la frise, avec sa popup (nom + lien vers le détail).
    La popup est en position fixe pour ne pas être coupée par la zone qui défile
    et pouvoir passer par-dessus le header et le footer.
--}}
<div x-data="{
    open: false,
    top: 0,
    left: 0,
    placer() {
        const rect = this.$refs.image.getBoundingClientRect();
        {{-- Demi-largeur de la popup (w-60 = 240px) + 8px de marge avec le bord de l'écran --}}
        const demiLargeur = 120 + 8;
        const centre = rect.left + rect.width / 2;
        this.left = Math.min(Math.max(centre, demiLargeur), window.innerWidth - demiLargeur);
        this.top = {{ $above ? 'rect.top - 12' : 'rect.bottom + 12' }};
    },
    basculer() {
        this.placer();
        this.open = !this.open;
    },
}" data-invention-url="{{ route('invention_detail', $invention) }}" x-on:keydown.escape.window="open = false" x-on:click.outside="open = false"
    x-on:scroll.window.capture="open && placer()" x-on:resize.window="open && placer()" class="relative">

    <button type="button" x-ref="image" x-on:click="basculer()" x-bind:aria-expanded="open"
        aria-controls="popup-invention-{{ $invention->id }}"
        class="block size-36 cursor-pointer overflow-hidden rounded-full border-4 border-custom-accent-two transition hover:scale-105 hover:border-custom-accent-one focus-visible:border-custom-accent-one focus-visible:outline-none">
        <img src="{{ $invention->image_url }}" alt="{{ $invention->nom_invention }}"
            class="size-full object-cover">
    </button>

    <div id="popup-invention-{{ $invention->id }}" x-cloak x-show="open" x-transition
        x-bind:style="`top: ${top}px; left: ${left}px`" @class([
            'fixed z-60 w-60 -translate-x-1/2 rounded-lg border border-custom-accent-two bg-custom-bg-one p-4 text-center text-custom-font shadow-xl',
            '-translate-y-full' => $above,
        ])>
        <p class="mb-3 font-semibold">{{ $invention->nom_invention }}</p>
        <a href="{{ route('invention_detail', $invention) }}"
            class="inline-block rounded-md bg-custom-accent-one px-4 py-2 text-sm font-semibold text-custom-bg-two transition hover:bg-custom-accent-two hover:text-custom-font">
            Découvrir l'invention
        </a>
    </div>
</div>
