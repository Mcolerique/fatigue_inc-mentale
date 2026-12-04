{{--
    Popup de connexion / inscription, incluse sur toutes les pages pour les visiteurs (templates/base).
    S'ouvre via l'événement Alpine "open-auth" (bouton du header),
    ou automatiquement au chargement s'il y a des erreurs ou un message à afficher.
--}}
@php
    $authTab = match (true) {
        $errors->register->any(), session('authTab') === 'register' => 'register',
        $errors->login->any(), session()->has('openAuth'), session('authTab') === 'login' => 'login',
        default => null,
    };

    $inputClass = 'rounded-md bg-white px-3 py-2 text-black';
    $tabClass = 'flex-1 rounded-md py-2 font-medium transition';
@endphp

<dialog
    x-data="{ tab: @js($authTab ?? 'login') }"
    @if ($authTab) x-init="$el.showModal()" @endif
    x-on:open-auth.window="tab = $event.detail; $el.showModal()"
    x-on:click.self="$el.close()"
    class="m-auto w-full max-w-md rounded-xl bg-custom-bg-one text-custom-font backdrop:bg-black/60"
>
    <div class="p-6">
        <form method="dialog" class="flex justify-end">
            <button class="text-2xl leading-none hover:text-custom-accent-one" aria-label="Fermer">&times;</button>
        </form>

        {{-- Session expirée pendant la connexion / l'inscription (voir bootstrap/app.php) --}}
        @if (session('authTab') && session('sessionExpiree'))
            <p class="mb-4 rounded-md bg-amber-600 px-4 py-2 text-sm">{{ session('sessionExpiree') }}</p>
        @endif

        <div class="mb-6 flex gap-2">
            <button type="button" x-on:click="tab = 'login'"
                    :class="tab === 'login' ? 'bg-custom-accent-two' : 'hover:bg-custom-bg-two'"
                    class="{{ $tabClass }}">Connexion</button>
            <button type="button" x-on:click="tab = 'register'"
                    :class="tab === 'register' ? 'bg-custom-accent-two' : 'hover:bg-custom-bg-two'"
                    class="{{ $tabClass }}">Créer un compte</button>
        </div>

        {{-- Connexion --}}
        <form x-show="tab === 'login'" method="POST" action="{{ route('login.submit') }}" class="flex flex-col gap-4">
            @csrf

            <label class="flex flex-col gap-1">
                Identifiant
                <input type="text" name="identifiant" value="{{ old('identifiant') }}" required autocomplete="username"
                       class="{{ $inputClass }}">
                @error('identifiant', 'login') <span class="text-sm text-red-400">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1">
                Mot de passe
                <input type="password" name="mot_de_passe" required autocomplete="current-password"
                       class="{{ $inputClass }}">
                @error('mot_de_passe', 'login') <span class="text-sm text-red-400">{{ $message }}</span> @enderror
            </label>

            <button type="submit" class="rounded-md bg-custom-accent-two py-2 font-medium transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                Se connecter
            </button>
        </form>

        {{-- Inscription --}}
        <form x-show="tab === 'register'" method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
            @csrf

            <label class="flex flex-col gap-1">
                Identifiant
                <input type="text" name="identifiant" value="{{ old('identifiant') }}" required autocomplete="username"
                       class="{{ $inputClass }}">
                @error('identifiant', 'register') <span class="text-sm text-red-400">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1">
                Mot de passe
                <input type="password" name="mot_de_passe" required autocomplete="new-password"
                       class="{{ $inputClass }}">
                @error('mot_de_passe', 'register') <span class="text-sm text-red-400">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1">
                Confirmer le mot de passe
                <input type="password" name="mot_de_passe_confirmation" required autocomplete="new-password"
                       class="{{ $inputClass }}">
            </label>

            <label class="flex flex-col gap-1">
                Durée de conservation des données
                <select name="conservation" class="{{ $inputClass }}">
                    <option value="courte" @selected(old('conservation') === 'courte')>Courte</option>
                    <option value="longue" @selected(old('conservation') === 'longue')>Longue</option>
                </select>
                @error('conservation', 'register') <span class="text-sm text-red-400">{{ $message }}</span> @enderror
            </label>

            <button type="submit" class="rounded-md bg-custom-accent-two py-2 font-medium transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                Créer mon compte
            </button>
        </form>
    </div>
</dialog>
