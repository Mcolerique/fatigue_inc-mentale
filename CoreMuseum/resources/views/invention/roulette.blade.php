@extends('templates.base')

@section('title', 'roulette')

@section('body')

    <h1 class="text-4xl font-bold text-center text-white">La roue des inventions</h1>
    <p class="mt-2 mb-12 text-center text-white">Lance la roue et découvre une invention au hasard.</p>

    @if ($inventions->isEmpty())
        <p class="rounded-2xl border border-custom-accent-two bg-white/5 px-6 py-4 text-white">
            Aucune invention à mettre dans la roue pour le moment.
        </p>
    @else
        @php
            $n = $inventions->count();

            // Couleurs de la charte + couleur du texte lisible dessus
            $palette = [
                ['bg' => '#645e9d', 'text' => '#ffffff'],
                ['bg' => '#2d2244', 'text' => '#ffffff'],
                ['bg' => '#a7cced', 'text' => '#201e1f'],
                ['bg' => '#201e1f', 'text' => '#ffffff'],
            ];
            $colors = [];
            foreach ($inventions as $i => $inv) {
                $colors[$i] = $palette[$i % count($palette)];
            }
            // Le dernier quartier touche le premier : on évite qu'ils aient la même couleur
            if ($n > 1 && $colors[$n - 1] === $colors[0]) {
                $colors[$n - 1] = $palette[2];
            }

            $stops = [];
            foreach ($inventions as $i => $inv) {
                $from = round($i * $segment, 3);
                $to = round(($i + 1) * $segment, 3);
                $stops[] = "{$colors[$i]['bg']} {$from}deg {$to}deg";
            }
            $gradient = 'conic-gradient(' . implode(', ', $stops) . ')';

            $textSize = $n > 12 ? 'text-[10px]' : 'text-xs sm:text-sm';
        @endphp

        {{-- "group" : toute la page réagit quand le bouton radio caché est coché (= roue lancée) --}}
        <div class="text-white group flex flex-col items-center gap-12">

            {{-- Radio caché : un radio coché ne peut pas être décoché, la roue ne revient donc pas en arrière --}}
            <input type="radio" id="spin" name="spin" class="sr-only">

            <div class="relative">

                {{-- Flèche fixe en haut, pointée vers le bas --}}
                <div class="absolute left-1/2 -top-4 z-20 size-0 -translate-x-1/2 border-x-[14px] border-t-[30px] border-x-transparent border-t-white drop-shadow-lg"></div>

                {{-- Le disque : tourne vers --angle quand le radio est coché.
                     6 s de décélération, désactivée si l'utilisateur réduit les animations. --}}
                <div
                    id="roue"
                    class="relative size-80 overflow-hidden rounded-full border-8 border-custom-accent-one shadow-2xl shadow-black/60 transition-transform duration-[6000ms] ease-[cubic-bezier(0.12,0.7,0.1,1)] group-has-[input:checked]:rotate-(--angle) sm:size-[26rem] motion-reduce:duration-0"
                    style="--angle: {{ $rotation }}deg; background: {{ $gradient }};"
                >
                    {{-- Traits de séparation entre les quartiers --}}
                    @foreach ($inventions as $i => $inv)
                        <div class="absolute left-1/2 top-1/2 h-px w-1/2 origin-left bg-white/25"
                             style="transform: rotate({{ round($i * $segment - 90, 3) }}deg);"></div>
                    @endforeach

                    {{-- Noms. Moitié droite : le texte part du centre vers le bord.
                         Moitié gauche : le texte part du bord vers le centre (toujours à l'endroit). --}}
                    @foreach ($inventions as $i => $inv)
                        @php $mid = ($i + 0.5) * $segment; @endphp

                        @if ($mid <= 180)
                            <div class="absolute left-1/2 top-1/2 flex h-0 w-1/2 origin-left items-center justify-end pr-4"
                                 style="transform: rotate({{ round($mid - 90, 3) }}deg); color: {{ $colors[$i]['text'] }};">
                                <span class="line-clamp-2 w-[62%] break-words text-right font-semibold leading-tight {{ $textSize }}">
                                    {{ $inv->nom_invention }}
                                </span>
                            </div>
                        @else
                            <div class="absolute right-1/2 top-1/2 flex h-0 w-1/2 origin-right items-center justify-start pl-4"
                                 style="transform: rotate({{ round($mid - 270, 3) }}deg); color: {{ $colors[$i]['text'] }};">
                                <span class="line-clamp-2 w-[62%] break-words text-left font-semibold leading-tight {{ $textSize }}">
                                    {{ $inv->nom_invention }}
                                </span>
                            </div>
                        @endif
                    @endforeach
                </div>

                {{-- Moyeu au centre --}}
                <div class="absolute inset-0 z-10 m-auto size-16 rounded-full border-4 border-custom-accent-one bg-custom-bg-one shadow-lg"></div>
            </div>

            {{-- Bouton : un <label> qui coche le radio --}}
            <label for="spin"
                   class="cursor-pointer select-none rounded-full bg-custom-accent-one px-10 py-4 text-lg font-bold text-[#201e1f] shadow-lg shadow-black/30 transition hover:scale-105 hover:bg-white active:scale-95 group-has-[input:checked]:pointer-events-none group-has-[input:checked]:opacity-40 group-has-[input:focus-visible]:outline-4 group-has-[input:focus-visible]:outline-offset-4 group-has-[input:focus-visible]:outline-white motion-reduce:transition-none">
                Lancer la roue
            </label>

            {{-- Résultat : apparaît quand la roue s'arrête (6 s après le lancement) --}}
            <div id="resultats" aria-live="polite"
                 class="w-full max-w-md translate-y-4 rounded-2xl border border-custom-accent-two bg-white/10 p-6 text-center opacity-0 shadow-xl backdrop-blur transition duration-700 delay-[6000ms] group-has-[input:checked]:translate-y-0 group-has-[input:checked]:opacity-100 motion-reduce:delay-0 motion-reduce:transition-none">
                <p class="text-sm uppercase tracking-widest text-white/70">La roue a choisi</p>
                <p class="mt-2 text-3xl font-bold text-custom-accent-one">{{ $winner->nom_invention }}</p>
                <p class="mt-1 italic">{{ $winner->date_invention_formatee }}</p>

                <div class="mt-6 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('invention_detail', $winner) }}"
                       class="rounded-full bg-custom-accent-one px-6 py-2 font-semibold text-[#201e1f] transition hover:bg-white">
                        Voir l'invention
                    </a>
                    {{-- Recharger la page tire un nouveau gagnant --}}
                    <a href="{{ route('roulette') }}"
                       class="rounded-full border border-custom-accent-one px-6 py-2 font-semibold text-custom-accent-one transition hover:bg-custom-accent-one hover:text-[#201e1f]">
                        Relancer
                    </a>
                </div>
            </div>

        </div>

        {{-- Quand la rotation de la roue se termine, on défile jusqu'au résultat --}}
        <script>
            const roue = document.getElementById('roue');
            const resultat = document.getElementById('resultats');

            roue?.addEventListener('transitionend', (e) => {
                if (e.target === roue) {
                    resultat?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        </script>
    @endif
@endsection