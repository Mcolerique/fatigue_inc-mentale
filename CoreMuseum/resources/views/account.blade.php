@extends('templates.base')

@section('title', 'Mon compte')
@section('body')
    <div class="mx-auto flex max-w-4xl flex-col gap-6 px-4 py-8 text-custom-font">
        <h1 class="text-2xl font-bold">Mon compte</h1>

        @if (session('status'))
            <p class="rounded-md bg-green-700 px-4 py-2">{{ session('status') }}</p>
        @endif

        @if ($user->isAdmin())
            <x-admin-panel :pending-users="$pendingUsers" :pending-inventions="$pendingInventions"
                :validated-inventions="$validatedInventions" :themes="$themes" :active-tab="$activeTab" />
        @endif

        {{-- Statut d'acceptation --}}
        <section class="rounded-xl border-2 border-custom-accent-two p-6">
            <h2 class="mb-3 text-lg font-semibold">Statut de mon compte</h2>
            <span class="inline-block rounded-full px-3 py-1 text-sm font-semibold {{ $user->statut->badgeClasses() }}">
                {{ $user->statut->label() }}
            </span>
            <p class="mt-3 text-sm">{{ $user->statut->description() }}</p>
        </section>

        {{-- Informations --}}
        <section class="rounded-xl border-2 border-custom-accent-two p-6">
            <h2 class="mb-3 text-lg font-semibold">Mes informations</h2>
            <dl class="grid grid-cols-[max-content_1fr] gap-x-6 gap-y-2">
                <dt class="font-medium text-custom-accent-one">Identifiant</dt>
                <dd>{{ $user->identifiant }}</dd>

                <dt class="font-medium text-custom-accent-one">Email</dt>
                <dd>{{ $user->email }}</dd>

                <dt class="font-medium text-custom-accent-one">Conservation des données</dt>
                <dd>{{ ucfirst($user->conservation) }}</dd>

                <dt class="font-medium text-custom-accent-one">Membre depuis</dt>
                <dd>{{ $user->created_at?->format('d/m/Y') }}</dd>
            </dl>
        </section>

        {{-- Inventions : l'ajout sera codé plus tard --}}
        <section class="rounded-xl border-2 border-custom-accent-two p-6">
            <h2 class="mb-3 text-lg font-semibold">Mes inventions</h2>
            <p class="text-sm">L'ajout d'inventions arrive bientôt.</p>
        </section>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="rounded-md bg-custom-accent-two px-4 py-2 font-medium transition hover:bg-custom-accent-one hover:text-custom-bg-two">
                Se déconnecter
            </button>
        </form>
    </div>
@endsection
