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
            $stops = [];
            foreach ($inventions as $i => $inv) {
                $from = round($i * $segment, 3);
                $to = round(($i + 1) * $segment, 3);
                $stops[] = "{$palette[$wedgeColors[$i]]['bg']} {$from}deg {$to}deg";
            }
            $gradient = 'conic-gradient(' . implode(', ', $stops) . ')';

            $textSize = $inventions->count() > 12 ? 'text-[10px]' : 'text-xs sm:text-sm';
        @endphp

        {{-- "group" : toute la page réagit quand le bouton radio caché est coché (= roue lancée).
             x-data : paris (score, mise, répartition des coefficients). Le composant "roulette" est défini en bas de page. --}}
        <div x-data="roulette(@js($config))"
             x-on:compteur-changed.window="score = $event.detail"
             class="text-white group flex flex-col items-center gap-12">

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
                        @php
                            $mid = ($i + 0.5) * $segment;
                            $textColor = $palette[$wedgeColors[$i]]['text'];
                        @endphp

                        @if ($mid <= 180)
                            <div class="absolute left-1/2 top-1/2 flex h-0 w-1/2 origin-left items-center justify-end pr-4"
                                 style="transform: rotate({{ round($mid - 90, 3) }}deg); color: {{ $textColor }};">
                                <span class="line-clamp-2 w-[62%] break-words text-right font-semibold leading-tight {{ $textSize }}">
                                    {{ $inv->nom_invention }}
                                </span>
                            </div>
                        @else
                            <div class="absolute right-1/2 top-1/2 flex h-0 w-1/2 origin-right items-center justify-start pl-4"
                                 style="transform: rotate({{ round($mid - 270, 3) }}deg); color: {{ $textColor }};">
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

            {{-- Paris (facultatifs) : verrouillés dès que la roue est lancée --}}
            @if ($betting)
                <div class="w-full max-w-md rounded-2xl border border-custom-accent-two bg-white/10 p-6 shadow-xl backdrop-blur transition group-has-[input:checked]:pointer-events-none group-has-[input:checked]:opacity-60">

                    <div class="flex items-baseline justify-between gap-4">
                        <h2 class="text-lg font-semibold">Parier (facultatif)</h2>
                        <p class="text-sm text-white/70">
                            Score :
                            <span class="text-xl font-bold text-custom-accent-one" x-text="score"></span>
                        </p>
                    </div>

                    <p class="mt-1 text-sm text-white/70">
                        Répartis les coefficients entre les couleurs : un ×0,5, deux ×1 et un ×2.
                        Quand la roue s'arrête, ta mise est multipliée par le coefficient de la couleur sortie.
                    </p>
                    <p class="mt-1 text-sm text-custom-accent-one" x-show="score === 0">
                        Tu n'as aucun point : clique sur le logo du musée pour en gagner.
                    </p>

                    {{-- Une ligne par couleur : on choisit son coefficient.
                         Choisir un coefficient déjà pris échange les deux couleurs, la répartition reste toujours valide. --}}
                    <div class="mt-4 flex flex-col gap-3">
                        <template x-for="c in colors" :key="c.key">
                            <div class="flex items-center gap-3 rounded-xl border border-white/20 px-4 py-3">
                                <span class="size-6 shrink-0 rounded-full border border-white/40" :style="'background:' + c.bg"></span>
                                <div class="flex-1">
                                    <p class="font-semibold" x-text="c.name"></p>
                                    <p class="text-xs text-white/70" x-text="c.wedges + ' sur ' + total + ' quartiers (' + Math.round(100 * c.wedges / total) + ' %)'"></p>
                                </div>
                                <div class="flex gap-1">
                                    <template x-for="m in choices" :key="m">
                                        <button type="button"
                                                x-on:click="setMult(c.key, m)"
                                                :aria-pressed="assign[c.key] === m"
                                                :aria-label="c.name + ' : coefficient ×' + fmt(m)"
                                                :disabled="launched"
                                                class="rounded-lg border px-2.5 py-1.5 text-sm font-bold transition"
                                                :class="assign[c.key] === m
                                                    ? 'border-custom-accent-one bg-custom-accent-one text-custom-bg-two'
                                                    : 'border-white/30 text-white hover:border-white/70'"
                                                x-text="'×' + fmt(m)"></button>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Montant de la mise --}}
                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <label for="mise" class="font-semibold">Mise</label>
                        <input id="mise" type="number" min="0" step="1" :max="score" x-model.number="bet" :disabled="launched"
                               class="w-28 rounded-lg border border-white/30 bg-custom-bg-two px-3 py-2 text-white focus:border-custom-accent-one focus:outline-none">
                        <button type="button" x-on:click="bet = Math.floor(score / 2)" :disabled="launched"
                                class="rounded-lg border border-custom-accent-one px-3 py-2 text-sm font-semibold text-custom-accent-one transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                            Moitié
                        </button>
                        <button type="button" x-on:click="bet = score" :disabled="launched"
                                class="rounded-lg border border-custom-accent-one px-3 py-2 text-sm font-semibold text-custom-accent-one transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                            Tout
                        </button>
                    </div>

                    <p class="mt-3 text-sm text-red-300" role="alert" x-show="error" x-text="error"></p>
                </div>
            @endif

            {{-- Bouton : un <label> qui coche le radio. Le clic passe par launch() qui vérifie la mise :
                 si elle est invalide, le clic est annulé et la roue ne démarre pas. --}}
            <label for="spin" x-on:click="launch($event)"
                   class="cursor-pointer select-none rounded-full bg-custom-accent-one px-10 py-4 text-lg font-bold text-[#201e1f] shadow-lg shadow-black/30 transition hover:scale-105 hover:bg-white active:scale-95 group-has-[input:checked]:pointer-events-none group-has-[input:checked]:opacity-40 group-has-[input:focus-visible]:outline-4 group-has-[input:focus-visible]:outline-offset-4 group-has-[input:focus-visible]:outline-white motion-reduce:transition-none">
                Lancer la roue
            </label>

            {{-- Résultat : apparaît quand la roue s'arrête (6 s après le lancement) --}}
            <div id="resultats" aria-live="polite"
                 class="w-full max-w-md translate-y-4 rounded-2xl border border-custom-accent-two bg-white/10 p-6 text-center opacity-0 shadow-xl backdrop-blur transition duration-700 delay-[6000ms] group-has-[input:checked]:translate-y-0 group-has-[input:checked]:opacity-100 motion-reduce:delay-0 motion-reduce:transition-none">
                <p class="text-sm uppercase tracking-widest text-white/70">La roue a choisi</p>
                <p class="mt-2 text-3xl font-bold text-custom-accent-one">{{ $winner->nom_invention }}</p>
                <p class="mt-1 italic">{{ $winner->date_invention_formatee }}</p>

                {{-- Résultat du pari, rempli par finish() --}}
                <p class="mt-4 rounded-lg bg-white/10 px-4 py-3 text-sm font-semibold" x-show="resolved && message" x-text="message"></p>

                <div class="mt-6 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('invention_detail', $winner) }}"
                       class="rounded-full bg-custom-accent-one px-6 py-2 font-semibold text-[#201e1f] transition hover:bg-white">
                        Voir l'invention
                    </a>
                    {{-- Recharger la page tire un nouveau gagnant --}}
                    <a href="{{ route('roulette') }}"
                       class="rounded-full border border-custom-accent-one px-6 py-2 font-semibold text-custom-accent-one transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                        Relancer
                    </a>
                </div>
            </div>

        </div>

        {{-- Composant Alpine de la roulette. Il est enregistré ici, avant le démarrage d'Alpine. --}}
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('roulette', (cfg) => ({
                    colors: cfg.colors,              // { key, name, bg, wedges } pour chaque couleur
                    total: cfg.total,                // nombre total de quartiers
                    choices: cfg.choices,            // coefficients proposés : 0,5 / 1 / 2
                    assign: [...cfg.defaultAssign],  // assign[clé de couleur] = coefficient choisi
                    winnerColor: cfg.winnerColor,
                    score: 0,
                    bet: 0,
                    stake: 0,                        // mise réellement engagée
                    allIn: false,                    // tout le score a été misé (achievement "tout perdre")
                    locked: [],                      // copie de la répartition au moment du lancement
                    launched: false,
                    resolved: false,
                    error: '',
                    message: '',

                    init() {
                        // Même stockage que le header (layouts/header), qui est le seul à enregistrer le score
                        try { this.score = Number(sessionStorage.getItem('compteur')) || 0; } catch (e) {}
                    },

                    fmt(m) { return String(m).replace('.', ','); },

                    // Donne le coefficient m à la couleur "key".
                    // Si une autre couleur l'avait déjà, elle reçoit l'ancien coefficient de "key" (échange) :
                    // on garde donc toujours exactement un ×0,5, deux ×1 et un ×2.
                    setMult(key, m) {
                        if (this.launched || this.assign[key] === m) return;
                        const other = this.assign.findIndex((v, k) => k !== key && v === m);
                        this.assign[other] = this.assign[key];
                        this.assign[key] = m;
                    },

                    // Met à jour le score et le transmet au header, qui l'affiche et l'enregistre
                    setScore(v) {
                        this.score = v;
                        window.dispatchEvent(new CustomEvent('compteur-set', { detail: v }));
                    },

                    launch(e) {
                        if (this.launched) { e.preventDefault(); return; }

                        const bet = Math.floor(Number(this.bet) || 0);
                        if (bet > 0) {
                            if (bet > this.score) { this.error = "Tu n'as pas assez de points pour cette mise."; e.preventDefault(); return; }

                            // La mise est débitée dès le lancement et la répartition est figée
                            this.stake = bet;
                            this.allIn = bet === Math.floor(this.score);
                            this.locked = [...this.assign];
                            this.setScore(this.score - bet);
                        } else if (Number(this.bet) < 0) {
                            this.error = "La mise ne peut pas être négative.";
                            e.preventDefault();
                            return;
                        }

                        this.error = '';
                        this.launched = true;

                        // Résolution du pari quand la roue s'arrête (tout de suite si animations réduites)
                        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                        setTimeout(() => this.finish(), reduce ? 0 : 6000);
                    },

                    // m : coefficient sorti, diff : gain (ou perte si négatif) du pari
                    verifierAchievements(m, diff) {
                        if (m === 2) {
                            window.debloquerAchievement('roulette-double');
                        }
                        if (this.allIn && diff < 0) {
                            window.debloquerAchievement('roulette-tout-perdre');
                        }

                        let gainsTotal = 0;
                        try { gainsTotal = Number(sessionStorage.getItem('roulette_gains_total')) || 0; } catch (e) {}
                        gainsTotal += Math.max(0, diff);
                        try { sessionStorage.setItem('roulette_gains_total', gainsTotal); } catch (e) {}

                        if (gainsTotal >= 10000000) {
                            window.debloquerAchievement('roulette-10-millions');
                        }
                    },

                    finish() {
                        this.resolved = true;

                        if (this.stake > 0) {
                            const landed = this.colors.find(c => c.key === this.winnerColor);
                            const m = this.locked[this.winnerColor];
                            const won = Math.floor(this.stake * m);
                            const diff = won - this.stake;
                            const bilan = diff > 0 ? `+${diff}` : (diff < 0 ? `${diff}` : 'ni gain ni perte');

                            this.setScore(this.score + won);
                            this.message = `${landed.name} est sorti avec ×${this.fmt(m)} : ta mise de ${this.stake} devient ${won} (${bilan}).`;
                            this.verifierAchievements(m, diff);
                        }

                        // On défile jusqu'au résultat une fois la carte mise à jour
                        this.$nextTick(() => {
                            document.getElementById('resultats')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        });
                    },
                }));
            });
        </script>
    @endif
@endsection