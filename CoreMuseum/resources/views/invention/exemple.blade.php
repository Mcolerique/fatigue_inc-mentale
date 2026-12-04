@extends('templates.invention')

@section('title', $invention->nom_invention)

@if ($invention->ref_image)
    @section('image', asset('img/' . $invention->ref_image))
@endif
@section('image_alt', $invention->nom_invention)

@section('description')
    <h1 class="text-3xl font-semibold text-icy-blue">{{ $invention->nom_invention }}</h1>
    <p class="mb-4 italic">{{ $invention->date_invention_formatee }}</p>
    <p class="whitespace-pre-line">{{ $invention->description }}</p>
@endsection