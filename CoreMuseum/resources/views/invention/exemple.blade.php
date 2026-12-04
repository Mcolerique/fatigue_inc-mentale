@extends('templates.invention')

@section('title', $invention->nom_invention)

@if ($invention->ref_image)
    @section('image', asset('img/' . $invention->ref_image))
@endif
@section('image_alt', $invention->nom_invention)


@section('description')
    <h1 class="text-3xl font-semibold text-icy-blue">{{ $invention->nom_invention }}</h1>
    <div class="mb-4">
        <p class="italic">{{ $invention->date_invention_formatee }}</p>
        @if ($invention->themes->isNotEmpty())
            <ul class="mt-2 flex flex-wrap gap-2" aria-label="Thèmes de l'invention">
                @foreach ($invention->themes as $theme)
                    <li class="rounded-full bg-custom-accent-two px-3 py-1 text-sm font-medium">{{ ucfirst($theme->nom) }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    <p class="whitespace-pre-line">{{ $invention->description }}</p>
    {{-- Easter egg : lien vers la roulette, uniquement sur l'invention n°21 (Balatro 2) --}}
    @if ((int) $invention->id === 21)
        <a href="{{ route('roulette') }}"
            class="mt-8 inline-block rounded-full bg-custom-accent-one px-6 py-3 font-semibold text-custom-bg-two shadow-lg shadow-black/30 transition hover:scale-105 hover:bg-white active:scale-95">
            Tenter ma chance à la roulette
        </a>
    @endif
@endsection
