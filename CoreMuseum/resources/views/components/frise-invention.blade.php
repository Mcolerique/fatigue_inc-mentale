@props(['invention', 'above' => true])

{{-- Image d'une invention sur la frise, avec sa popup (nom + lien vers le détail) --}}
<div x-data="{ open: false }" x-on:keydown.escape.window="open = false" x-on:click.outside="open = false"
    class="relative">

    <button type="button" x-on:click="open = !open" x-bind:aria-expanded="open"
        aria-controls="popup-invention-{{ $invention->id }}"
        class="block size-36 cursor-pointer overflow-hidden rounded-full border-4 border-custom-accent-two transition hover:scale-105 hover:border-custom-accent-one focus-visible:border-custom-accent-one focus-visible:outline-none">
        <img src="{{ asset('img/' . $invention->ref_image) }}" alt="{{ $invention->nom_invention }}"
            class="size-full object-cover">
    </button>

    <div id="popup-invention-{{ $invention->id }}" x-cloak x-show="open" x-transition
        @class([
            'absolute left-1/2 z-30 w-60 -translate-x-1/2 rounded-lg border border-custom-accent-two bg-custom-bg-one p-4 text-center text-custom-font shadow-xl',
            'bottom-full mb-3' => $above,
            'top-full mt-3' => !$above,
        ])>
        <p class="mb-3 font-semibold">{{ $invention->nom_invention }}</p>
        <a href="{{ route('invention_detail', $invention) }}"
            class="inline-block rounded-md bg-custom-accent-one px-4 py-2 text-sm font-semibold text-custom-bg-two transition hover:bg-custom-accent-two hover:text-custom-font">
            Découvrir l'invention
        </a>
    </div>
</div>
