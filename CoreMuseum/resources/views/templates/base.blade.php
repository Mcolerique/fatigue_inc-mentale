<!DOCTYPE html>
<html lang="fr" class="h-full overscroll-none bg-custom-bg-one">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="min-h-screen flex bg-radial-[at_25%_25%] to-custom-bg-one from-custom-bg-two text-custom-font flex h-dvh flex-col overflow-hidden overscroll-none ">
    @include('layouts.header')

    <main class="min-h-0 flex-1 overflow-y-auto overscroll-none bg-custom-bg-two ">
        @section('body')

        @show
    </main>

    @include('layouts.footer')

    @guest
        <x-auth-modal />
    @endguest
</body>

</html>
