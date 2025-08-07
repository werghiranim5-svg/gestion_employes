@extends('layouts.app')

@section('title', 'Détail de la demande de congé')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-3xl">
    <h1 class="text-2xl font-bold mb-6">Détail de la demande de congé</h1>

    <div class="bg-white shadow rounded-lg p-6 border border-gray-200">
        <div class="mb-4">
            <strong class="text-gray-700">Dates :</strong>
            <p class="mt-1 text-gray-900">
                {{ \Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y') }} 
                &rarr; 
                {{ \Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y') }}
            </p>
        </div>

        <div class="mb-4">
            <strong class="text-gray-700">Motif :</strong>
            <p class="mt-1 text-gray-900">{{ $demande->motif }}</p>
        </div>

        <div class="mb-4">
            <strong class="text-gray-700">Statut :</strong>
            @php
                $etatColors = [
                    'en attente' => 'bg-yellow-200 text-yellow-800',
                    'valide' => 'bg-green-200 text-green-800',
                    'refuse' => 'bg-red-200 text-red-800',
                ];
            @endphp
            <span class="inline-block px-3 py-1 rounded text-sm {{ $etatColors[$demande->statut] ?? 'bg-gray-200 text-gray-800' }}">
                {{ ucfirst($demande->statut) }}
            </span>
        </div>

        @if($demande->statut === 'en attente')
        <div class="mt-6">
            <form action="{{ route('employe.demandes.destroy', $demande->id) }}" method="POST" onsubmit="return confirm('Voulez-vous annuler cette demande ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    Annuler la demande
                </button>
            </form>
        </div>
        @endif

        <div class="mt-6">
            <a href="{{ route('employe.demandes.index') }}" class="text-blue-600 hover:underline">
                &larr; Retour à la liste des demandes
            </a>
        </div>
    </div>
</div>
@endsection
