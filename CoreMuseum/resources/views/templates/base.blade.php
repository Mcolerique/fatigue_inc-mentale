@vite(['resources/css/app.css', 'resources/js/app.js'])

<title>@yield('title')</title>
@include('layouts.header')

<body>
    @section('body')

    @show
</body>
@include('layouts.footer')
