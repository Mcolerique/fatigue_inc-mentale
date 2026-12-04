@props(['pendingUsers', 'scheduledClosures', 'pendingInventions', 'validatedInventions', 'themes', 'activeTab'])

@php
    $tabs = [
        'utilisateurs' => ['Utilisateurs en attente', $pendingUsers->count()],
        'inventions' => ['Inventions en attente', $pendingInventions->count()],
        'suppression' => ['Supprimer une invention', null],
        'themes' => ['Thèmes', null],
        'fermetures' => ['Fermetures programmées', $scheduledClosures->count()],
    ];
    $buttonBase = 'rounded-md px-3 py-1 text-sm font-medium transition';
@endphp

<section x-data="{ tab: '{{ $activeTab }}' }" class="rounded-xl border-2 border-custom-accent-one p-6">
    <h2 class="mb-4 text-lg font-semibold">Panneau d'administration</h2>

    {{-- Onglets --}}
    <div role="tablist" class="mb-6 flex flex-wrap gap-2 border-b border-custom-accent-two pb-3">
        @foreach ($tabs as $key => [$label, $count])
            <button type="button" role="tab" x-on:click="tab = '{{ $key }}'"
                x-bind:aria-selected="tab === '{{ $key }}'"
                x-bind:class="tab === '{{ $key }}' ? 'bg-custom-accent-one text-custom-bg-two' : 'hover:bg-custom-accent-two'"
                class="flex items-center gap-2 rounded-md px-4 py-2 text-sm font-semibold transition">
                {{ $label }}
                @if ($count)
                    <span class="rounded-full bg-amber-500 px-2 text-xs text-black">{{ $count }}</span>
                @endif
            </button>
        @endforeach
    </div>

    {{-- Utilisateurs en attente de validation --}}
    <div x-show="tab === 'utilisateurs'" @if ($activeTab !== 'utilisateurs') x-cloak @endif>
        @forelse ($pendingUsers as $pendingUser)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-custom-accent-two/50 py-3 last:border-0">
                <div>
                    <p class="font-semibold">{{ $pendingUser->identifiant }}</p>
                    <p class="text-sm text-custom-accent-one">Inscrit le {{ $pendingUser->created_at?->format('d/m/Y') }}</p>
                </div>
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('admin.users.validate', $pendingUser) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="{{ $buttonBase }} bg-green-600 hover:bg-green-500">Valider</button>
                    </form>
                    <form method="POST" action="{{ route('admin.users.refuse', $pendingUser) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="{{ $buttonBase }} bg-red-600 hover:bg-red-500">Refuser</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-sm">Aucun utilisateur en attente de validation.</p>
        @endforelse
    </div>

    {{-- Inventions en attente de validation --}}
    <div x-show="tab === 'inventions'" @if ($activeTab !== 'inventions') x-cloak @endif>
        @forelse ($pendingInventions as $pendingInvention)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-custom-accent-two/50 py-3 last:border-0">
                <div>
                    <a href="{{ route('invention_detail', $pendingInvention) }}" class="font-semibold underline-offset-2 hover:underline">
                        {{ $pendingInvention->nom_invention }}
                    </a>
                    <p class="text-sm text-custom-accent-one">{{ $pendingInvention->date_invention_formatee }}</p>
                </div>
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('admin.inventions.validate', $pendingInvention) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="{{ $buttonBase }} bg-green-600 hover:bg-green-500">Valider</button>
                    </form>
                    <form method="POST" action="{{ route('admin.inventions.refuse', $pendingInvention) }}"
                        x-on:submit="if (! confirm('Refuser cette invention ? Elle sera supprimée.')) $event.preventDefault()">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="{{ $buttonBase }} bg-red-600 hover:bg-red-500">Refuser</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-sm">Aucune invention en attente de validation.</p>
        @endforelse
    </div>

    {{-- Suppression d'inventions validées --}}
    <div x-show="tab === 'suppression'" @if ($activeTab !== 'suppression') x-cloak @endif>
        @forelse ($validatedInventions as $validatedInvention)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-custom-accent-two/50 py-3 last:border-0">
                <div>
                    <a href="{{ route('invention_detail', $validatedInvention) }}" class="font-semibold underline-offset-2 hover:underline">
                        {{ $validatedInvention->nom_invention }}
                    </a>
                    <p class="text-sm text-custom-accent-one">{{ $validatedInvention->date_invention_formatee }}</p>
                </div>
                <form method="POST" action="{{ route('admin.inventions.destroy', $validatedInvention) }}"
                    x-on:submit="if (! confirm('Supprimer définitivement cette invention ?')) $event.preventDefault()">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="{{ $buttonBase }} bg-red-600 hover:bg-red-500">Supprimer</button>
                </form>
            </div>
        @empty
            <p class="text-sm">Aucune invention publiée.</p>
        @endforelse
    </div>

    {{-- Création de thèmes --}}
    <div x-show="tab === 'themes'" @if ($activeTab !== 'themes') x-cloak @endif class="flex flex-col gap-6">
        <form method="POST" action="{{ route('admin.themes.store') }}" class="flex flex-col gap-2">
            @csrf
            <label for="theme-nom" class="font-medium">Nouveau thème</label>
            <div class="flex flex-wrap gap-2">
                <input id="theme-nom" name="nom" type="text" maxlength="50" required value="{{ old('nom') }}"
                    class="flex-1 rounded-md border border-custom-accent-two bg-custom-bg-two px-3 py-2">
                <button type="submit"
                    class="rounded-md bg-custom-accent-two px-4 py-2 font-medium transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                    Créer
                </button>
            </div>
            @error('nom', 'theme')
                <p class="text-sm text-red-400">{{ $message }}</p>
            @enderror
        </form>

        <div>
            <h3 class="mb-2 font-medium">Thèmes existants</h3>
            @forelse ($themes as $theme)
                <span class="mb-2 mr-1 inline-block rounded-full bg-custom-accent-two px-3 py-1 text-sm">{{ $theme->nom }}</span>
            @empty
                <p class="text-sm">Aucun thème pour l'instant.</p>
            @endforelse
        </div>
    </div>

    {{-- Fermetures de comptes programmées --}}
    <div x-show="tab === 'fermetures'" @if ($activeTab !== 'fermetures') x-cloak @endif>
        @if ($scheduledClosures->isEmpty())
            <p class="text-sm">Aucune fermeture de compte programmée.</p>
        @else
            <table class="w-full text-left text-sm">
                <caption class="sr-only">Comptes dont la fermeture est programmée, par échéance</caption>
                <thead>
                    <tr class="border-b border-custom-accent-two">
                        <th scope="col" class="py-2">Identifiant</th>
                        <th scope="col" class="py-2">Demandée le</th>
                        <th scope="col" class="py-2">Conservation</th>
                        <th scope="col" class="py-2">Fermeture le</th>
                        <th scope="col" class="py-2">Rappel</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($scheduledClosures as $closure)
                        <tr class="border-b border-custom-accent-two/50 last:border-0">
                            <th scope="row" class="py-2 font-semibold">{{ $closure->identifiant }}</th>
                            <td class="py-2">{{ $closure->date_demande_suppression?->format('d/m/Y') }}</td>
                            <td class="py-2">{{ ucfirst($closure->conservation) }}</td>
                            <td class="py-2">{{ $closure->date_fermeture->format('d/m/Y') }}</td>
                            <td class="py-2">
                                {{ $closure->rappel_fermeture_envoye_le ? 'Envoyé le '.$closure->rappel_fermeture_envoye_le->format('d/m/Y') : 'À venir' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</section>
