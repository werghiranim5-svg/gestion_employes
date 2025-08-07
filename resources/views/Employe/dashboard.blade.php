@extends('layouts.app')

@section('title', 'Dashboard Employé')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-5xl">

    <h1 class="text-3xl font-bold mb-6">Bienvenue, {{ $user->name }}</h1>

    <!-- Informations personnelles -->
    <section class="bg-white shadow rounded p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Informations personnelles</h2>
        <ul class="space-y-2 text-gray-700">
            <li><strong>Nom :</strong> {{ $user->name }}</li>
            <li><strong>Poste :</strong> {{ $user->poste ?? 'Non renseigné' }}</li>
            <li><strong>Email :</strong> {{ $user->email }}</li>
            <li><strong>Date d'embauche :</strong> {{ $user->date_embauche ? $user->date_embauche->format('d/m/Y') : 'Non renseignée' }}</li>
        </ul>
    </section>

    <!-- Résumé des congés -->
    <section class="bg-white shadow rounded p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Mes demandes de congés récentes</h2>

        @if($conges->isEmpty())
            <p class="text-gray-600">Vous n'avez pas encore fait de demandes de congés.</p>
        @else
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="border-b px-4 py-2">Période</th>
                        <th class="border-b px-4 py-2">Motif</th>
                        <th class="border-b px-4 py-2">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($conges as $conge)
                    <tr>
                        <td class="border-b px-4 py-2">
                            {{ \Carbon\Carbon::parse($conge->date_debut)->format('d/m/Y') }} - 
                            {{ \Carbon\Carbon::parse($conge->date_fin)->format('d/m/Y') }}
                        </td>
                        <td class="border-b px-4 py-2">{{ $conge->motif }}</td>
                        <td class="border-b px-4 py-2">
                            @if($conge->statut == 'en_attente')
                                <span class="text-yellow-500 font-semibold">En attente</span>
                            @elseif($conge->statut == 'approuve')
                                <span class="text-green-600 font-semibold">Approuvé</span>
                            @else
                                <span class="text-red-600 font-semibold">Refusé</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <div class="mt-4">
            <a href="{{ route('employe.demandes.create') }}" class="inline-block bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                Nouvelle demande de congé
            </a>
        </div>
    </section>

   

</div>
@endsection
