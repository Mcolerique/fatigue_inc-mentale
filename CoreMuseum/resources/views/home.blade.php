@extends('templates.base')

@section('title', 'Home')
@section('body')
    <script>
        function friseGame() {
            // ---- Réglages du jeu (pixels et secondes) ----
            const SIZE = 48;          // taille du logo (= h-12 / w-12 du header)
            const SPEED_X = 200;      // vitesse horizontale (modérée)
            const GRAVITY = 1500;     // accélération vers le bas
            const MAX_FALL = 520;     // vitesse de chute max (plus rapide que SPEED_X)
            const FLAP = -430;        // impulsion donnée à chaque appui de touche
            const HITBOX_PAD = 6;     // tolérance : la zone de collision est un peu plus petite que le logo
            const START_DELAY = 800;  // ms avant le départ, le temps que les cartes se placent
            const GAP = 24;           // = pb-6 / pt-6
            const DELAI_OUVERTURE_INVENTION = 1000; // ms entre la collision et l'ouverture de la page de l'invention

            let g = null;             // état de la partie en cours (hors réactivité Alpine, mis à jour à chaque frame)
            let messageTimer = null;

            return {
                playing: false,
                message: '',
                unlocked: false, // devient vrai dès que le score a dépassé 0 une fois, et le reste ensuite

                init() {
                    try {
                        this.unlocked = sessionStorage.getItem('frise_jeu_debloque') === '1';
                    } catch (e) {}
                    this.unlock(this.readScore());
                },

                unlock(score) {
                    if (this.unlocked || !(Number(score) >= 1)) return;
                    this.unlocked = true;
                    try {
                        sessionStorage.setItem('frise_jeu_debloque', '1');
                    } catch (e) {}
                },

                // ---- Score : il vit dans le header (usineHeader) ----
                // Lecture : le header enregistre son compteur dans sessionStorage à chaque changement
                readScore() {
                    try {
                        return Math.max(0, Number(sessionStorage.getItem('compteur')) || 0);
                    } catch (e) {
                        return 0;
                    }
                },

                // Écriture : on passe par l'événement que le header écoute déjà
                writeScore(value) {
                    this.$dispatch('compteur-set', value);
                },

                flash(text) {
                    this.message = text;
                    clearTimeout(messageTimer);
                    messageTimer = setTimeout(() => { this.message = ''; }, 3500);
                },

                // ---- Cartes ----
                randomizeCards(halves) {
                    halves.forEach(half => {
                        const card = half.firstElementChild;
                        if (!card) return;

                        // ~10 % des cartes restent au milieu
                        if (Math.random() < 0.1) {
                            half.style.setProperty('--offset', '0px');
                            return;
                        }

                        const max = Math.max(0, half.clientHeight - GAP - card.offsetHeight);
                        half.style.setProperty('--offset', (Math.random() * max) + 'px');
                    });
                },

                resetCards() {
                    this.$root.querySelectorAll('[data-frise-half]')
                        .forEach(half => half.style.removeProperty('--offset'));
                },

                // ---- Partie ----
                start(event) {
                    if (this.playing) return;
                    if (event && event.currentTarget) event.currentTarget.blur();

                    const scroller = this.$refs.scroller;
                    const content = this.$refs.content;
                    const player = this.$refs.player;
                    const halves = [...this.$root.querySelectorAll('[data-frise-half]')];

                    this.randomizeCards(halves);
                    scroller.scrollLeft = 0;
                    player.style.width = player.style.height = SIZE + 'px';

                    g = {
                        scroller, content, player,
                        cards: halves.map(h => h.firstElementChild).filter(Boolean),
                        next: 0,                                    // prochaine carte à dépasser
                        x: 0,                                       // tout à gauche de la frise
                        y: content.clientHeight / 2 - SIZE / 2,     // à hauteur de la ligne
                        vy: 0,
                        startedAt: performance.now(),
                        last: null,
                        raf: 0,
                    };

                    this.playing = true;
                    this.message = '';
                    this.draw();
                    g.raf = requestAnimationFrame(t => this.tick(t));
                },

                draw() {
                    g.player.style.transform = `translate(${g.x}px, ${g.y}px)`;
                },

                tick(now) {
                    if (!g) return;
                    if (g.last === null) g.last = now;
                    const dt = Math.min((now - g.last) / 1000, 0.05);
                    g.last = now;

                    // Physique (après le délai de départ)
                    if (now - g.startedAt >= START_DELAY) {
                        g.vy = Math.min(g.vy + GRAVITY * dt, MAX_FALL);
                        g.x += SPEED_X * dt;
                        g.y += g.vy * dt;

                        // Le haut de l'écran bloque le logo, mais pas le bas
                        if (g.y < 0) { g.y = 0; g.vy = 0; }

                        // Une fois le logo entièrement sorti par le bas : défaite
                        if (g.y >= g.content.clientHeight) {
                            return this.end(false);
                        }
                    }

                    // Rendu + caméra qui suit le logo
                    this.draw();
                    g.scroller.scrollLeft = Math.max(0, g.x - g.scroller.clientWidth * 0.2);

                    // Collisions (les cartes sont dans l'ordre de la frise ; celles déjà dépassées sont ignorées)
                    const p = g.player.getBoundingClientRect();
                    const hit = {
                        left: p.left + HITBOX_PAD, right: p.right - HITBOX_PAD,
                        top: p.top + HITBOX_PAD, bottom: p.bottom - HITBOX_PAD,
                    };

                    for (let i = g.next; i < g.cards.length; i++) {
                        const r = g.cards[i].getBoundingClientRect();
                        if (r.left > p.right) break; // cette carte et les suivantes sont encore loin

                        if (hit.right > r.left && hit.left < r.right && hit.bottom > r.top && hit.top < r.bottom) {
                            return this.end(false, g.cards[i]);
                        }
                        if (i === g.next && r.right < p.left) g.next++;
                    }

                    // Bout de la frise
                    if (g.x >= g.content.scrollWidth - SIZE) {
                        return this.end(true);
                    }

                    g.raf = requestAnimationFrame(t => this.tick(t));
                },

                // obstacle : la carte d'invention percutée (null si la partie se termine autrement)
                end(won, obstacle = null) {
                    cancelAnimationFrame(g.raf);
                    g = null;
                    this.playing = false;
                    this.resetCards();

                    const before = this.readScore();
                    const after = won ? Math.floor(before * 5) : Math.floor(before / 2);
                    const diff = Math.abs(after - before).toLocaleString('fr-FR');
                    this.writeScore(after);

                    if (won) {
                        window.debloquerAchievement('flappy-pingouin');
                    }

                    this.flash(won
                        ? `Bravo ! Score × 5 (+${diff})`
                        : `Perdu ! Score divisé par 2 (−${diff})`);

                    // Ouvre la page de l'invention percutée (URL portée par components/frise-invention),
                    // après un court délai pour laisser lire le message de défaite.
                    // Le score est enregistré tout de suite pour ne pas être perdu pendant le changement de page.
                    if (obstacle?.dataset.inventionUrl) {
                        try { sessionStorage.setItem('compteur', after); } catch (e) {}
                        const url = obstacle.dataset.inventionUrl;
                        setTimeout(() => { window.location.href = url; }, DELAI_OUVERTURE_INVENTION);
                    }
                },

                // ---- Clavier : n'importe quelle touche fait « battre des ailes » ----
                onKey(e) {
                    if (!this.playing || !g || e.repeat || e.ctrlKey || e.metaKey || e.altKey) return;
                    if ([' ', 'Enter', 'ArrowUp', 'ArrowDown'].includes(e.key)) e.preventDefault();
                    g.vy = FLAP;
                },
            };
        }
    </script>

    {{-- x-data ici pour que le bouton, le jeu et la frise partagent la même logique --}}
    <div class="relative h-full" x-data="friseGame()" x-on:keydown.window="onKey($event)"
        x-on:compteur-changed.window="unlock($event.detail)">

    {{-- La molette verticale fait défiler la frise horizontalement (le défilement horizontal natif, ex. pavé tactile, est conservé) --}}
    <section x-ref="scroller"
        x-on:wheel="if (playing) {
            $event.preventDefault();
        } else if (Math.abs($event.deltaY) > Math.abs($event.deltaX)) {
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
            <div x-ref="content" class="relative flex h-full min-w-max px-16">
                {{-- Ligne de la frise --}}
                <div class="absolute inset-x-0 top-1/2 h-1 -translate-y-1/2 bg-custom-accent-two"></div>

                {{-- Le joueur --}}
                <img x-ref="player" x-show="playing" style="display: none"
                    src="{{ asset('img/tux.png') }}" alt=""
                    class="pointer-events-none absolute left-0 top-0 z-20 select-none object-contain mask-radial-farthest-corner will-change-transform">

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

    {{-- Bouton de jeu + message de fin de partie (le score s'affiche dans le header) --}}
    @unless ($inventions->isEmpty())
        <div class="absolute bottom-4 left-4 z-20 flex items-center gap-3">
            <button type="button" x-on:click="start($event)" :disabled="playing"
                x-show="unlocked" style="display: none"
                class="rounded-full bg-custom-accent-one px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:opacity-90 active:scale-95 disabled:cursor-not-allowed disabled:opacity-60"
                x-text="playing ? 'En jeu…' : '🎮 Jouer'">
                🎮 Jouer
            </button>

            <div x-show="message" x-text="message" style="display: none"
                class="rounded-full bg-custom-bg-two px-4 py-3 text-sm font-semibold text-custom-accent-one shadow-lg"></div>
        </div>
    @endunless
    </div>
@endsection

