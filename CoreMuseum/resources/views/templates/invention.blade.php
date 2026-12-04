@extends('templates.base')

@section('title', 'Invention')

@section('body')
    <div class="flex flex-col text-custom-font items-center">
        <figure class="w-160 max-w-full">
            @hasSection('image')
                <img src="@yield('image')" alt="@yield('image_alt')"
                    class="w-160 max-w-full max-h-128 object-contain rounded-lg">
            @else
                {{-- Emplacement affiché tant qu'aucune image n'est fournie --}}
                <div
                    class="w-160 max-w-full h-80 rounded-lg bg-dusty-grape/30 border border-dusty-grape flex items-center justify-center text-icy-blue">
                    Image de l'invention
                </div>
            @endif
        </figure>

        {{-- texte de presentation, sous l'image --}}
        <section class="w-full max-w-prose text-lg leading-relaxed">
            @hasSection('description')
                @yield('description')
            @else
                <p>Texte de présentation de l'invention.</p>
            @endif
        </section>
    </div>

@endsection
