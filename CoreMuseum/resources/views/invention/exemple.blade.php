@extends('templates.invention')

@section('title', $invention->nom)

@if ($invention->image_ref)
    @section('image', asset('img/' . $invention->image_ref))
@endif
@section('image_alt', $invention->nom)

@section('description')
    <h1 class="text-3xl font-semibold text-icy-blue">{{ $invention->nom }}</h1>
    <p class="mb-4 italic">{{ $invention->annee }}</p>
    <p class="whitespace-pre-line">{{ $invention->description }}</p>
@endsection