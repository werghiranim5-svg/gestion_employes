@extends('layouts.app')

@section('title', 'Gestion des demandes')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6">Toutes les demandes de congés</h1>

    @if($demandes->isEmpty())
        <p>Aucune demande trouvée.</p>
    @else
        <table class="min-w-full bg-white rounded shadow overflow-hidden">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="py-3 px-6 text-left">Employé</th>
                    <th class="py-3 px-6 text-left">Dates</th>
                    <th class="py-3 px-6 text-left">Motif</th>
                    <th class="py-3 px-6 text-left">Statut</th>
                    <th class="py-3 px-6 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($demandes as $demande)
                    <tr class="border-b hover:bg-gray-100">
                        <td class="py-3 px-6">{{ $demande->employe->user->name ?? 'N/A' }}</td>
                        <td class="py-3 px-6">{{ \Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y') }}</td>
                        <td class="py-3 px-6">{{ $demande->motif }}</td>
                        <td class="py-3 px-6">
                            @if($demande->statut === 'en_attente')
                                <span class="text-yellow-600 font-semibold">En attente</span>
                            @elseif($demande->statut === 'valide')
                                <span class="text-green-600 font-semibold">Validé</span>
                            @elseif($demande->statut === 'refuse')
                                <span class="text-red-600 font-semibold">Refusé</span>
                            @else
                                {{ $demande->statut }}
                            @endif
                        </td>
                        <td class="py-3 px-6 text-center space-x-2">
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
                                <span class="text-gray-500 italic">Aucune action</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6">
            {{ $demandes->links() }}
        </div>
    @endif
</div>
@endsection
