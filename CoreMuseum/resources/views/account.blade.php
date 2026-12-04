@extends('templates.base')

@php
    // Onglet ouvert au chargement : le formulaire s'il contient des erreurs,
    // sinon celui demandé par la redirection, sinon le profil.
    $initialTab = $errors->invention->any() ? 'create' : session('tab', 'profile');

    $tabClass = 'rounded-md px-4 py-2 text-sm font-medium transition';
    $inputClass = 'rounded-md bg-white px-3 py-2 text-black';
    $cardClass = 'rounded-xl border-2 border-custom-accent-two p-6';
@endphp

@section('title', 'Mon compte')
@section('body')
    <div x-data="{ tab: @js($initialTab) }" class="mx-auto flex max-w-4xl flex-col gap-6 px-4 py-8 text-custom-font">
        <h1 class="text-2xl font-bold">Mon compte</h1>

        @if (session('status'))
            <p role="status" class="rounded-md bg-green-700 px-4 py-2">{{ session('status') }}</p>
        @endif

        @if ($notifications->isNotEmpty())
            <section role="alert" aria-labelledby="notifications-title"
                     class="rounded-xl border-2 border-amber-500 bg-amber-500/10 p-4">
                <h2 id="notifications-title" class="mb-2 font-semibold">Rappels</h2>
                <ul class="flex list-disc flex-col gap-1 pl-5">
                    @foreach ($notifications as $notification)
                        <li>{{ $notification->data['message'] }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($user->isAdmin())
            <x-admin-panel :pending-users="$pendingUsers" :scheduled-closures="$scheduledClosures" :pending-inventions="$pendingInventions"
                :validated-inventions="$validatedInventions" :themes="$themes" :active-tab="$activeTab" />
        @endif

        {{-- Onglets --}}
        <nav class="flex flex-wrap gap-2 border-b border-custom-accent-two pb-2">
            <button type="button" x-on:click="tab = 'profile'"
                    :class="tab === 'profile' ? 'bg-custom-accent-two' : 'hover:bg-custom-bg-one'"
                    class="{{ $tabClass }}">Mon profil</button>
            <button type="button" x-on:click="tab = 'create'"
                    :class="tab === 'create' ? 'bg-custom-accent-two' : 'hover:bg-custom-bg-one'"
                    class="{{ $tabClass }}">Proposer une invention</button>
            <button type="button" x-on:click="tab = 'pending'"
                    :class="tab === 'pending' ? 'bg-custom-accent-two' : 'hover:bg-custom-bg-one'"
                    class="{{ $tabClass }}">Inventions en attente ({{ $myPendingInventions->count() }})</button>
            <button type="button" x-on:click="tab = 'achievements'"
                    :class="tab === 'achievements' ? 'bg-custom-accent-two' : 'hover:bg-custom-bg-one'"
                    class="{{ $tabClass }}">Achievements ({{ $myAchievements->count() }})</button>
        </nav>

        {{-- Onglet : profil --}}
        <div x-show="tab === 'profile'" class="flex flex-col gap-6">
            <section class="{{ $cardClass }}">
                <h2 class="mb-3 text-lg font-semibold">Statut de mon compte</h2>
                <span class="inline-block rounded-full px-3 py-1 text-sm font-semibold {{ $user->statut->badgeClasses() }}">
                    {{ $user->statut->label() }}
                </span>
                <p class="mt-3 text-sm">{{ $user->statut->description() }}</p>

                @if ($user->hasScheduledClosure())
                    <p class="mt-3">
                        Fermeture définitive prévue le
                        <strong><time datetime="{{ $user->date_fermeture->toDateString() }}">{{ $user->date_fermeture->format('d/m/Y') }}</time></strong>
                        (conservation {{ $user->conservation }}, demande faite le {{ $user->date_demande_suppression->format('d/m/Y') }}).
                    </p>
                    <p class="mt-1 text-sm">
                        Un rappel vous sera affiché ici {{ App\Models\Myuser::JOURS_RAPPEL_AVANT_FERMETURE }} jours avant la fermeture.
                        D'ici là, vous pouvez changer d'avis.
                    </p>
                    <form method="POST" action="{{ route('account.closure.cancel') }}" class="mt-4">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="rounded-md bg-green-700 px-4 py-2 font-medium text-white transition hover:bg-green-600">
                            Annuler la fermeture
                        </button>
                    </form>
                @endif
            </section>

            <section class="{{ $cardClass }}">
                <h2 class="mb-3 text-lg font-semibold">Mes informations</h2>
                <dl class="grid grid-cols-[max-content_1fr] gap-x-6 gap-y-2">
                    <dt class="font-medium text-custom-accent-one">Identifiant</dt>
                    <dd>{{ $user->identifiant }}</dd>

                    <dt class="font-medium text-custom-accent-one">Membre depuis</dt>
                    <dd>{{ $user->created_at?->format('d/m/Y') }}</dd>
                </dl>
            </section>

            @unless ($user->hasScheduledClosure())
                <section class="{{ $cardClass }}" aria-labelledby="closure-title">
                    <h2 id="closure-title" class="mb-3 text-lg font-semibold">Fermer mon compte</h2>
                    <p class="mb-4 text-sm">
                        La fermeture est programmée : votre compte reste ouvert jusqu'à l'échéance, vous recevez un rappel
                        {{ App\Models\Myuser::JOURS_RAPPEL_AVANT_FERMETURE }} jours avant, et vous pouvez annuler à tout moment d'ici là.
                        À l'échéance, votre compte est supprimé ; vos inventions publiées restent au musée sans votre identifiant.
                    </p>

                    <form method="POST" action="{{ route('account.closure.schedule') }}" class="flex flex-col gap-4">
                        @csrf

                        <fieldset class="flex flex-col gap-2" @error('conservation', 'fermeture') aria-describedby="closure-conservation-error" @enderror>
                            <legend class="mb-1 font-medium">Durée de conservation avant la fermeture définitive</legend>
                            @foreach (App\Models\Myuser::DELAIS_CONSERVATION as $conservation => $days)
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="conservation" value="{{ $conservation }}"
                                           @checked(old('conservation', $user->conservation) === $conservation)
                                           class="size-4 accent-custom-accent-one">
                                    {{ $conservation === 'courte' ? 'Standard' : 'Longue' }} : {{ $days }} jours
                                    (fermeture le {{ now()->addDays($days)->format('d/m/Y') }})
                                </label>
                            @endforeach
                            @error('conservation', 'fermeture') <span id="closure-conservation-error" class="text-sm text-red-300">{{ $message }}</span> @enderror
                        </fieldset>

                        <label class="flex flex-col gap-1">
                            Confirmez avec votre mot de passe
                            <input type="password" name="mot_de_passe" required autocomplete="current-password"
                                   @error('mot_de_passe', 'fermeture') aria-invalid="true" aria-describedby="closure-password-error" @enderror
                                   class="{{ $inputClass }}">
                            @error('mot_de_passe', 'fermeture') <span id="closure-password-error" class="text-sm text-red-300">{{ $message }}</span> @enderror
                        </label>

                        <button type="submit"
                            class="self-start rounded-md bg-red-700 px-4 py-2 font-medium text-white transition hover:bg-red-600">
                            Programmer la fermeture
                        </button>
                    </form>
                </section>
            @endunless

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="rounded-md bg-custom-accent-two px-4 py-2 font-medium transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                    Se déconnecter
                </button>
            </form>
        </div>

        {{-- Onglet : proposer une invention --}}
        <section x-show="tab === 'create'" class="{{ $cardClass }}">
            <h2 class="mb-4 text-lg font-semibold">Proposer une invention</h2>

            @can('create', App\Models\Invention::class)
                <form method="POST" action="{{ route('account.inventions.store') }}" enctype="multipart/form-data"
                      class="flex flex-col gap-4">
                    @csrf

                    <label class="flex flex-col gap-1">
                        Nom de l'invention
                        <input type="text" name="nom_invention" value="{{ old('nom_invention') }}" required maxlength="255"
                               class="{{ $inputClass }}">
                        @error('nom_invention', 'invention') <span class="text-sm text-red-400">{{ $message }}</span> @enderror
                    </label>

                    <label class="flex flex-col gap-1">
                        Date de l'invention
                        <input type="date" name="date_invention" value="{{ old('date_invention') }}" required
                               class="{{ $inputClass }}">
                        @error('date_invention', 'invention') <span class="text-sm text-red-400">{{ $message }}</span> @enderror
                    </label>

                    <label class="flex flex-col gap-1">
                        Description
                        <textarea name="description" rows="5" required maxlength="5000"
                                  class="{{ $inputClass }}">{{ old('description') }}</textarea>
                        @error('description', 'invention') <span class="text-sm text-red-400">{{ $message }}</span> @enderror
                    </label>

                    <label class="flex flex-col gap-1">
                        Image (2 Mo maximum)
                        <input type="file" name="image" accept="image/*" required
                               class="rounded-md border border-custom-accent-two px-3 py-2 file:mr-3 file:rounded-md file:border-0 file:bg-custom-accent-two file:px-3 file:py-1 file:text-custom-font">
                        @error('image', 'invention') <span class="text-sm text-red-400">{{ $message }}</span> @enderror
                    </label>

                    <fieldset class="flex flex-col gap-2">
                        <legend class="mb-1">Thèmes (un ou plusieurs)</legend>

                        @forelse ($themes as $theme)
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="themes[]" value="{{ $theme->id }}"
                                       @checked(in_array($theme->id, old('themes', [])))
                                       class="size-4 accent-custom-accent-one">
                                {{ ucfirst($theme->nom) }}
                            </label>
                        @empty
                            <p class="text-sm italic">Aucun thème n'est disponible pour le moment.</p>
                        @endforelse

                        @error('themes', 'invention') <span class="text-sm text-red-400">{{ $message }}</span> @enderror
                        @error('themes.*', 'invention') <span class="text-sm text-red-400">{{ $message }}</span> @enderror
                    </fieldset>

                    <p class="text-sm">Votre invention apparaîtra sur la frise une fois validée par un administrateur.</p>

                    <button type="submit"
                        class="self-start rounded-md bg-custom-accent-two px-4 py-2 font-medium transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                        Envoyer l'invention
                    </button>
                </form>
            @else
                <p>Vous pourrez proposer des inventions une fois votre compte validé par un administrateur.</p>
                <p class="mt-2 text-sm">Statut actuel : <strong>{{ $user->statut->label() }}</strong></p>
            @endcan
        </section>

        {{-- Onglet : inventions en attente --}}
        <section x-show="tab === 'pending'" class="{{ $cardClass }}">
            <h2 class="mb-4 text-lg font-semibold">Mes inventions en attente de validation</h2>

            @if ($myPendingInventions->isEmpty())
                <p class="text-sm italic">Aucune invention en attente.</p>
            @else
                <ul class="flex flex-col divide-y divide-custom-accent-two">
                    @foreach ($myPendingInventions as $invention)
                        <li class="flex flex-col gap-1 py-3">
                            <span class="font-semibold">{{ $invention->nom_invention }}</span>
                            <span class="text-sm">
                                {{ $invention->date_invention_formatee }}
                                @if ($invention->themes->isNotEmpty())
                                    · {{ $invention->themes->pluck('nom')->map(fn ($nom) => ucfirst($nom))->join(', ') }}
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Onglet : achievements débloqués (ceux non réalisés ne sont pas affichés) --}}
        <section x-show="tab === 'achievements'" x-cloak class="{{ $cardClass }}">
            <h2 class="mb-4 text-lg font-semibold">Mes achievements débloqués</h2>

            @if ($myAchievements->isEmpty())
                <p class="text-sm italic">Aucun achievement débloqué pour le moment. Essayez de cliquer sur le titre du musée…</p>
            @else
                <ul class="grid gap-3 sm:grid-cols-2">
                    @foreach ($myAchievements as $achievement)
                        <li class="flex flex-col gap-1 rounded-lg border border-custom-accent-one bg-custom-bg-one p-4">
                            <span class="font-semibold text-custom-accent-one">{{ $achievement->titre }}</span>
                            <span class="text-sm">{{ $achievement->description }}</span>
                            <span class="text-xs text-white/60">
                                Débloqué le {{ $achievement->pivot->created_at->format('d/m/Y à H:i') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
