<header class="w-full shrink-0 z-50 text-custom-font border-b bg-custom-bg-one border-b-custom-bg-one"
        x-data="usineHeader()"
        x-init="init()"
        x-on:compteur-set.window="count = Number($event.detail) || 0">

    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-6 sm:px-6">

        {{-- Logo + titre (clic uniquement sur logo/titre) --}}
        <div class="flex items-center gap-4 shrink-0">
            <a x-on:click="cliquer()" class="flex items-center gap-3 cursor-pointer select-none">
                <img src="{{ asset('img/logo.png') }}" alt="Logo du Musée Incrémental"
                    class="h-12 w-12 shrink-0 object-contain mask-radial-farthest-corner">
                <h1 class="text-lg font-semibold leading-tight tracking-tight sm:text-xl">
                    Musée<br class="sm:hidden"> Incrémental
                </h1>
            </a>

            {{-- Bloc score décalé et bien séparé --}}
            <div x-cloak
                 x-show="count != 0 || prodPerSec() > 0"
                 class="ml-2 flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-3 py-1.5 whitespace-nowrap shrink-0">
                <span class="text-base font-bold text-custom-accent-one sm:text-lg"
                      x-text="Math.floor(count).toLocaleString('fr-FR')"></span>
                <span class="rounded-md bg-custom-accent-one/15 px-2 py-0.5 text-xs font-semibold text-custom-accent-one"
                      x-show="prodPerSec() > 0"
                      x-text="'+' + prodPerSec().toLocaleString('fr-FR') + '/s'"></span>
            </div>
        </div>

        {{-- Navigation + bouton Usines (visible uniquement à partir de 100 de score) + auth --}}
        <div class="flex items-center gap-2 sm:gap-6">
            <nav class="flex items-center gap-1">
                <a href="{{ route('invention_accueil') }}"
                    class="font-semibold rounded-md px-4 py-4 text-sm transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                    Accueil
                </a>

                <button type="button"
                    x-cloak
                    x-show="count >= 100 || totalFactories() > 0"
                    x-on:click="openShop = true"
                    class="relative font-semibold rounded-md px-4 py-4 text-sm transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                    Usines
                    <span x-show="hasAffordableUnlocked()"
                          class="ml-1.5 inline-block size-2 rounded-full bg-custom-accent-one"></span>
                </button>

                @guest
                    <button type="button" x-on:click="$dispatch('open-auth', 'login')"
                        class="font-semibold rounded-md px-4 py-4 text-sm transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                        Connexion
                    </button>
                @endguest

                @auth
                    <a href="{{ route('account') }}"
                        class="font-semibold rounded-md px-4 py-4 text-sm transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                        Mon compte
                    </a>
                @endauth
            </nav>
        </div>

    </div>

    {{-- Modale / panneau des usines --}}
    <div x-show="openShop"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-xs"
         x-on:keydown.escape.window="openShop = false">

        <div class="w-full max-w-xl rounded-2xl border border-custom-accent-two bg-custom-bg-one p-6 text-white shadow-2xl"
             x-on:click.outside="openShop = false">

            <div class="flex items-center justify-between border-b border-white/15 pb-4">
                <div>
                    <h2 class="text-xl font-bold">Usines du Musée</h2>
                    <p class="text-xs text-white/70">
                        Score actuel : <span class="font-bold text-custom-accent-one" x-text="Math.floor(count).toLocaleString('fr-FR')"></span>
                        · Production : <span class="font-bold text-custom-accent-one" x-text="'+' + prodPerSec().toLocaleString('fr-FR') + ' / s'"></span>
                    </p>
                </div>
                <button type="button" x-on:click="openShop = false"
                    class="rounded-lg border border-white/20 px-3 py-1.5 text-sm hover:bg-white/10">
                    Fermer
                </button>
            </div>

            <div class="mt-4 flex max-h-[65vh] flex-col gap-3 overflow-y-auto pr-1">
                <template x-for="u in factories" :key="u.id">
                    <div class="flex items-center justify-between gap-4 rounded-xl border p-4 transition"
                         :class="isUnlocked(u) ? 'border-white/20 bg-white/5' : 'border-white/10 bg-black/25 opacity-60'">

                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <p class="font-bold" x-text="u.name"></p>
                                <span class="rounded bg-white/10 px-2 py-0.5 text-xs font-semibold text-custom-accent-one"
                                      x-text="'×' + (owned[u.id] || 0)"></span>
                            </div>

                            <template x-if="isUnlocked(u)">
                                <p class="mt-1 text-xs text-white/75"
                                   x-text="'+' + u.gainPerSec.toLocaleString('fr-FR') + ' score / s par unité · Coût : ' + getCost(u).toLocaleString('fr-FR')"></p>
                            </template>

                            <template x-if="!isUnlocked(u)">
                                <p class="mt-1 text-xs text-amber-300"
                                   x-text="'Débloqué à ' + u.unlockAt.toLocaleString('fr-FR') + ' de score'"></p>
                            </template>
                        </div>

                        <button type="button"
                                :disabled="!canBuy(u)"
                                x-on:click="buy(u)"
                                class="shrink-0 rounded-xl px-4 py-2.5 text-sm font-bold transition"
                                :class="canBuy(u)
                                    ? 'bg-custom-accent-one text-custom-bg-two hover:bg-white cursor-pointer'
                                    : 'bg-white/10 text-white/40 cursor-not-allowed'">
                            Acheter
                        </button>
                    </div>
                </template>
            </div>

        </div>
    </div>
</header>

<script>
    function usineHeader() {
        return {
            count: 0,
            clics: 0, // nombre total de clics sur le titre (pour les achievements)
            openShop: false,
            owned: {},
            factories: [
                { id: 'atelier',    name: "Grok", unlockAt: 100,     baseCost: 100,     gainPerSec: 2.5 },
                { id: 'fonderie',   name: "Chat", unlockAt: 1000,    baseCost: 1000,    gainPerSec: 25 },
                { id: 'vapeur',     name: "Gemini",  unlockAt: 10000,   baseCost: 10000,   gainPerSec: 250 },
                { id: 'centrale',   name: "Copilot",   unlockAt: 100000,  baseCost: 100000,  gainPerSec: 2500 },
                { id: 'quantique',  name: "Claude, sans erreur stp", unlockAt: 1000000, baseCost: 1000000, gainPerSec: 25000 },
            ],

            // Achievement débloqué au premier achat de chaque usine
            achievementsUsines: {
                atelier: 'acheter-grok',
                fonderie: 'acheter-chat',
                vapeur: 'acheter-gemini',
                centrale: 'acheter-copilot',
                quantique: 'acheter-claude',
            },

            // Achievements débloqués selon le nombre total de clics
            paliersClics: { 1: 'cliquer-1', 10: 'cliquer-10', 100: 'cliquer-100', 10000: 'cliquer-10000' },

            init() {
                this.count = Number(sessionStorage.getItem('compteur')) || 0;
                this.clics = Number(sessionStorage.getItem('clics')) || 0;
                try {
                    this.owned = JSON.parse(sessionStorage.getItem('usines_musee') || '{}') || {};
                } catch (e) {
                    this.owned = {};
                }

                // Rattrape les achievements déjà mérités (ex. l'utilisateur vient de se connecter)
                this.verifierAchievements();

                this.$watch('count', (value) => {
                    const clean = Math.max(0, Number(value) || 0);
                    try { sessionStorage.setItem('compteur', clean); } catch (e) {}
                    this.$dispatch('compteur-changed', clean);
                });

                setInterval(() => {
                    const gain = this.prodPerSec();
                    if (gain > 0) {
                        this.count = (Number(this.count) || 0) + gain;
                    }
                }, 1000);
            },

            cliquer() {
                this.count++;
                this.clics++;
                try { sessionStorage.setItem('clics', this.clics); } catch (e) {}
                this.verifierAchievements();
            },

            verifierAchievements() {
                for (const [palier, code] of Object.entries(this.paliersClics)) {
                    if (this.clics >= Number(palier)) {
                        window.debloquerAchievement(code);
                    }
                }
                for (const [usine, code] of Object.entries(this.achievementsUsines)) {
                    if ((this.owned[usine] || 0) > 0) {
                        window.debloquerAchievement(code);
                    }
                }
            },

            getCost(u) {
                const qty = this.owned[u.id] || 0;
                return Math.floor(u.baseCost * Math.pow(1.15, qty));
            },

            isUnlocked(u) {
                return (Number(this.count) || 0) >= u.unlockAt || (this.owned[u.id] || 0) > 0;
            },

            canBuy(u) {
                return this.isUnlocked(u) && (Number(this.count) || 0) >= this.getCost(u);
            },

            hasAffordableUnlocked() {
                return this.factories.some((u) => this.canBuy(u));
            },

            totalFactories() {
                return Object.values(this.owned).reduce((sum, qty) => sum + (Number(qty) || 0), 0);
            },

            prodPerSec() {
                return this.factories.reduce((sum, u) => {
                    const qty = this.owned[u.id] || 0;
                    return sum + qty * (u.gainPerSec*0.5);
                }, 0);
            },

            buy(u) {
                if (!this.canBuy(u)) return;
                const cost = this.getCost(u);
                this.count = (Number(this.count) || 0) - cost;
                this.owned[u.id] = (this.owned[u.id] || 0) + 1;
                try {
                    sessionStorage.setItem('usines_musee', JSON.stringify(this.owned));
                } catch (e) {}
                window.debloquerAchievement(this.achievementsUsines[u.id]);
            },
        };
    }
</script>