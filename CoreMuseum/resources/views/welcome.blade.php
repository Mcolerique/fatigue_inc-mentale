@extends('templates.base')

@section('title', 'Home')
@section('body')
    <div x-data="{ count: 0 }">
        <button class="border" x-on:click="count++">Increment</button>

        <span x-text="count"></span>
    </div>
@endsection
