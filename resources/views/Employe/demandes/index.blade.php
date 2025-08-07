@extends('layouts.app')

@section('title', 'Mes demandes de congé')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Mes demandes de congé</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($demandes->isEmpty())
        <p class="text-gray-600">Vous n’avez encore fait aucune demande de congé.</p>
    @else
        <table class="min-w-full border border-gray-200 rounded-lg shadow-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2">Dates</th>
                    <th class="border px-4 py-2">Motif</th>
                    <th class="border px-4 py-2">État</th>
                    <th class="border px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($demandes as $demande)
                <tr class="hover:bg-gray-50">
                    <td class="border px-4 py-2">
                        {{ \Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y') }}
                        -
                        {{ \Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y') }}
                    </td>
                    <td class="border px-4 py-2">{{ $demande->motif }}</td>
                    <td class="border px-4 py-2">
                        @php
                            $etatColors = [
                                'en attente' => 'bg-gray-200 text-gray-800',
                                'valide' => 'bg-green-200 text-green-800',
                                'refuse' => 'bg-red-200 text-red-800',
                            ];
                        @endphp
                        <span class="px-2 py-1 rounded text-sm {{ $etatColors[$demande->statut] ?? 'bg-gray-200 text-gray-800' }}">
                            {{ ucfirst($demande->statut) }}
                        </span>
                    </td>
                    <td class="border px-4 py-2 text-center">
                        <a href="{{ route('employe.demandes.show', $demande->id) }}" class="text-blue-600 hover:underline">Voir</a>
                        
                        @if($demande->statut === 'en attente')
                            <form action="{{ route('employe.demandes.destroy', $demande->id) }}" method="POST" class="inline-block ml-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline"
                                    onclick="return confirm('Voulez-vous annuler cette demande ?')">
                                    Annuler
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="mt-4">
        <a href="{{ route('employe.demandes.create') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">
            Nouvelle demande de congé
        </a>
    </div>
</div>
@endsection
