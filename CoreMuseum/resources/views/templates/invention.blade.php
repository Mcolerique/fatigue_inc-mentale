<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Invention')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- Fond : dégradé midnight-violet -> shadow-grey (charte), texte principal en blanc --}}
<body class="min-h-screen flex flex-col bg-radial-[at_25%_25%] to-custom-bg-one from-custom-bg-two text-custom-font">

    @include('layouts.header')

    {{-- flex-1 : le footer reste collé en bas même si le contenu est court --}}
    <main class="flex-1 w-full px-6 py-12 flex flex-col items-center gap-8">

        <figure class="w-160 max-w-full">
            @hasSection('image')
                <img
                    src="@yield('image')"
                    alt="@yield('image_alt')"
                    class="w-160 max-w-full max-h-128 object-contain rounded-lg"
                >
            @else
                {{-- Emplacement affiché tant qu'aucune image n'est fournie --}}
                <div class="w-160 max-w-full h-80 rounded-lg bg-dusty-grape/30 border border-dusty-grape flex items-center justify-center text-icy-blue">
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

    </main>

    @include('layouts.footer')

</body>
</html>