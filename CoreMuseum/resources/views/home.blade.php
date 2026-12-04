@extends('templates.base')

@section('title', 'Home')
@section('body')
    <div class="relative h-full">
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
                        <div class="flex w-full flex-col items-center justify-end pb-6">
                            @if ($loop->odd)
                                <x-frise-invention :invention="$invention" :above="true" />
                            @else
                                <span class="text-lg font-semibold text-custom-accent-one">
                                    {{ substr($invention->date_invention, 0, 4) }}
                                </span>
                            @endif
                        </div>

                        {{-- Point sur la ligne --}}
                        <div class="z-10 size-5 rounded-full border-4 border-custom-bg-two bg-custom-accent-one"></div>

                        {{-- Moitié basse --}}
                        <div class="flex w-full flex-col items-center justify-start pt-6">
                            @if ($loop->even)
                                <x-frise-invention :invention="$invention" :above="false" />
                            @else
                                <span class="text-lg font-semibold text-custom-accent-one">
                                    {{ substr($invention->date_invention, 0, 4) }}
                                </span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    @if ($themes->isNotEmpty())
        <x-theme-filter :themes="$themes" :selected-theme-ids="$selectedThemeIds" />
    @endif
    </div>
@endsection
