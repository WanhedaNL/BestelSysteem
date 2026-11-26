<x-layout>
    <x-slot:title>Home</x-slot:title>
    @auth
    <h1>Welkom,{{ Auth::user()->name}}</h1>
    @endauth

</x-layout>
