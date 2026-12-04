@extends('templates.base')

@section('title', 'Home')
@section('body')
    {{-- x-data ici pour que le bouton et la frise partagent la même logique --}}
    <div class="relative h-full"
        x-data="{
            randomized: false,
            randomize() {
                const halves = this.$root.querySelectorAll('[data-frise-half]');

                // Deuxième clic : on remet tout au milieu
                if (this.randomized) {
                    halves.forEach(half => half.style.removeProperty('--offset'));
                    this.randomized = false;
                    return;
                }

                halves.forEach(half => {
                    const card = half.firstElementChild;
                    if (!card) return;

                    // ~10 % des cartes restent au milieu
                    if (Math.random() < 0.1) {
                        half.style.setProperty('--offset', '0px');
                        return;
                    }

                    const gap = 24; // = pb-6 / pt-6
                    const max = Math.max(0, half.clientHeight - gap - card.offsetHeight);
                    half.style.setProperty('--offset', (Math.random() * max) + 'px');
                });
                this.randomized = true;
            }
        }">

    {{-- La molette verticale fait défiler la frise horizontalement (le défilement horizontal natif, ex. pavé tactile, est conservé) --}}
    <section x-data
        x-on:wheel="if (Math.abs($event.deltaY) > Math.abs($event.deltaX)) {
            $event.preventDefault();
            $el.scrollLeft += $event.deltaMode === 1 ? $event.deltaY * 40 : $event.deltaY;
        }"
        class="h-full overflow-x-auto overflow-y-hidden">
        @if ($inventions->isEmpty())
            <p class="flex h-full items-center justify-center text-white">
                @if ($isFiltered)
                    Aucune invention ne correspond aux thèmes sélectionnés.
                @else
                    Pas d'inventions à vous montrer pour le moment désolé !
                @endif
            </p>
        @else
            <div class="relative flex h-full min-w-max px-16">
                {{-- Ligne de la frise --}}
                <div class="absolute inset-x-0 top-1/2 h-1 -translate-y-1/2 bg-custom-accent-two"></div>

                @foreach ($inventions as $invention)
                    <article class="grid h-full w-56 shrink-0 grid-rows-[1fr_auto_1fr] justify-items-center">
                        {{-- Moitié haute : image une fois sur deux, sinon la date --}}
                        @if ($loop->odd)
                            <div data-frise-half
                                class="flex w-full flex-col items-center justify-end pt-0 pb-[calc(1.5rem+var(--offset,0px))] transition-[padding] duration-500 ease-out">
                                <x-frise-invention :invention="$invention" :above="true" />
                            </div>
                        @else
                            <div class="flex w-full flex-col items-center justify-end pb-6">
                                <span class="text-lg font-semibold text-custom-accent-one">
                                    {{ substr($invention->date_invention, 0, 4) }}
                                </span>
                            </div>
                        @endif

                        {{-- Point sur la ligne --}}
                        <div class="z-10 size-5 rounded-full border-4 border-custom-bg-two bg-custom-accent-one"></div>

                        {{-- Moitié basse --}}
                        @if ($loop->even)
                            <div data-frise-half
                                class="flex w-full flex-col items-center justify-start pb-0 pt-[calc(1.5rem+var(--offset,0px))] transition-[padding] duration-500 ease-out">
                                <x-frise-invention :invention="$invention" :above="false" />
                            </div>
                        @else
                            <div class="flex w-full flex-col items-center justify-start pt-6">
                                <span class="text-lg font-semibold text-custom-accent-one">
                                    {{ substr($invention->date_invention, 0, 4) }}
                                </span>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    @if ($themes->isNotEmpty())
        <x-theme-filter :themes="$themes" :selected-theme-ids="$selectedThemeIds" />
    @endif

    {{-- Bouton hauteurs aléatoires / réinitialisation --}}
    @unless ($inventions->isEmpty())
        <button type="button" x-on:click="randomize()"
            class="absolute bottom-4 left-4 z-20 rounded-full bg-custom-accent-one px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:opacity-90 active:scale-95"
            x-text="randomized ? '↩ Remettre à la normale' : 'Jouer'">
            Jouer
        </button>
    @endunless
    </div>
@endsection

