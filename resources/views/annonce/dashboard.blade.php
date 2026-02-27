@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Gestion Immobilière</h2>
        <a href="{{ route('annonces.create') }}" 
           class="bg-blue-500 text-dark px-4 py-2 rounded mb-2 ">
            + Nouvelle annonce
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <div class="bg-white p-4 rounded shadow flex items-center">
            <div class="text-blue-500 mr-4 text-3xl">
                <i class="fas fa-home"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Annonces</p>
                <p class="font-bold text-xl">{{ $stats['total'] }}</p>
            </div>
        </div>

        
        <div class="bg-white p-4 rounded shadow flex items-center">
            <div class="text-green-500 mr-4 text-3xl">
                <i class="fas fa-wallet"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Valeur Totale (DH)</p>
                <p class="font-bold text-xl">{{ $stats['prix_total'] }}</p>
            </div>
        </div>

      
        <div class="bg-white p-4 rounded shadow flex items-center">
            <div class="text-purple-500 mr-4 text-3xl">
                <i class="fas fa-chart-line"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Prix Moyen</p>
                <p class="font-bold text-xl">{{ $stats['prix_moyen'] }}</p>
            </div>
        </div>

      
        <div class="bg-white p-4 rounded shadow flex items-center">
            <div class="text-orange-500 mr-4 text-3xl">
                <i class="fas fa-ruler-combined"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Surface Totale (m²)</p>
                <p class="font-bold text-xl">{{ $stats['surface_total'] }}</p>
            </div>
        </div>
    </div>
</div>
@endsection