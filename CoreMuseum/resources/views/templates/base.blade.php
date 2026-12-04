<!DOCTYPE html>
<html lang="fr" class="h-full overscroll-none bg-custom-bg-one">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#2d2244">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="h-dvh min-h-screen flex bg-radial-[at_25%_25%] to-custom-bg-one from-custom-bg-two text-custom-font flex-col overflow-hidden overscroll-none ">
    @include('layouts.header')

    {{-- Session expirée sur un formulaire (voir bootstrap/app.php). Pour la connexion, le message est dans la popup. --}}
    @if (session('sessionExpiree') && ! session('authTab'))
        <p role="alert" class="shrink-0 bg-amber-600 px-4 py-2 text-center text-sm text-custom-font">
            {{ session('sessionExpiree') }}
        </p>
    @endif

    <main class="min-h-0 flex-1 overflow-y-auto overscroll-none">
        @section('body')

        @show
    </main>

    @include('layouts.footer')

    <x-achievements />

    @guest
        <x-auth-modal />
    @endguest
</body>

</html>
