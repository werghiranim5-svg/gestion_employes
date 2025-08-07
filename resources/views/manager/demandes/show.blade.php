@extends('layouts.app')

@section('title', 'Détail demande de congé')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-lg">
    <h1 class="text-2xl font-bold mb-6">Détail de la demande</h1>

    <div class="bg-white rounded shadow p-6">
        <p><strong>Employé :</strong> {{ $demande->employe->user->name }}</p>
        <p><strong>Période :</strong> {{ \Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y') }}</p>
        <p><strong>Motif :</strong> {{ $demande->motif }}</p>
        <p><strong>Statut :</strong> 
            @if($demande->statut === 'en_attente')
                <span class="text-yellow-600 font-semibold">En attente</span>
            @elseif($demande->statut === 'valide')
                <span class="text-green-600 font-semibold">Validé</span>
            @elseif($demande->statut === 'refuse')
                <span class="text-red-600 font-semibold">Refusé</span>
            @else
                {{ $demande->statut }}
            @endif
        </p>

        <div class="mt-6 space-x-2">
            @if($demande->statut === 'en_attente')
                <form action="{{ route('manager.demandes.valider', $demande->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white py-1 px-3 rounded">Valider</button>
                </form>
                <form action="{{ route('manager.demandes.refuser', $demande->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white py-1 px-3 rounded">Refuser</button>
                </form>
            @else
                <p class="text-gray-500 italic">Aucune action disponible</p>
            @endif
        </div>

        <a href="{{ route('manager.demandes.index') }}" class="inline-block mt-6 text-indigo-600 hover:underline">Retour à la liste</a>
    </div>
</div>
@endsection
