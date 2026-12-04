{{--
    Déblocage des achievements depuis le JS des mini-jeux :
        window.debloquerAchievement('acheter-grok');
    Ne fait rien pour un visiteur non connecté. Un achievement déjà débloqué n'est pas renvoyé au serveur.
    Un nouveau déblocage affiche une notification en bas à droite.
--}}
@auth
    <script>
        window.debloquerAchievement = (() => {
            const dejaDebloques = new Set(@js(auth()->user()->achievements()->pluck('code')));
            const enCours = new Set();
            const url = @js(route('achievements.unlock', ['achievement' => '__CODE__']));

            return (code) => {
                if (dejaDebloques.has(code) || enCours.has(code)) {
                    return;
                }
                enCours.add(code);

                fetch(url.replace('__CODE__', encodeURIComponent(code)), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': @js(csrf_token()), 'Accept': 'application/json' },
                })
                    .then((reponse) => {
                        // 404 : achievement inconnu, inutile de réessayer
                        if (reponse.status === 404) {
                            dejaDebloques.add(code);
                        }
                        return reponse.ok ? reponse.json() : null;
                    })
                    .then((achievement) => {
                        if (!achievement) {
                            return;
                        }
                        dejaDebloques.add(code);
                        if (achievement.nouveau) {
                            window.dispatchEvent(new CustomEvent('achievement-debloque', { detail: achievement }));
                        }
                    })
                    .catch(() => {})
                    .finally(() => enCours.delete(code));
            };
        })();
    </script>

    {{-- Notifications de déblocage --}}
    <div x-data="{
            notifications: [],
            ajouter(achievement) {
                const id = Date.now() + Math.random();
                this.notifications.push({ id, ...achievement });
                setTimeout(() => this.notifications = this.notifications.filter((n) => n.id !== id), 5000);
            },
        }" x-on:achievement-debloque.window="ajouter($event.detail)" aria-live="polite"
        class="pointer-events-none fixed right-4 bottom-4 z-70 flex w-72 flex-col gap-2">
        <template x-for="notification in notifications" :key="notification.id">
            <div x-transition
                class="rounded-lg border border-custom-accent-one bg-custom-bg-one p-4 text-custom-font shadow-xl">
                <p class="text-xs font-semibold tracking-wide text-custom-accent-one uppercase">Achievement débloqué !</p>
                <p class="mt-1 font-bold" x-text="notification.titre"></p>
                <p class="text-sm text-white/75" x-text="notification.description"></p>
            </div>
        </template>
    </div>
@else
    <script>
        window.debloquerAchievement = () => {};
    </script>
@endauth
