@props(['github', 'alt', 'image'])

<section class="h-10/12 w-10/12 text-custom-font">
    <a rel="noopener noreferrer" target="_blank" href="{{ $github }}">
        <img class="size-full" alt="{{ $alt }}" src="{{ $image }}">
    </a>
    <h1 class="text-center">{{ $alt }}</h1>
</section>
