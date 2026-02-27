@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">{{ $annonce->titre }}</h1>

    @if($annonce->photo)
    <img src="{{ asset('storage/' . $annonce->photo) }}" 
         alt="{{ $annonce->titre }}" 
         class="mb-4 border rounded"
         style="max-width: 600px; max-height: 400px; width: auto; height: auto;">
    @endif
    <div class="mb-4 p-3 border rounded bg-gray-50">
            <p>{{ $annonce->description }}</p>
    </div>
    <p class="text-gray-700 mb-1">Ville : {{ $annonce->ville }}</p>
    <p class="text-gray-700 mb-4">Prix : {{ number_format($annonce->prix, 2) }} DH</p>  
    
    <p class="text-gray-700">Créé le : {{ $annonce->created_at->format('d/m/Y') }}</p>
    <p class="text-gray-700">Mis à jour le : {{ $annonce->updated_at->format('d/m/Y') }}</p>

    <a href="{{ route('annonces.index') }}" class="text-blue-500 mt-4 inline-block">← Retour aux annonces</a>
</div>
@endsection