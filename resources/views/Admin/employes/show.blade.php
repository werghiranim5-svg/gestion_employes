@extends('layouts.app')

@section('title', 'Détails employé')

@section('content')
    <h2 class="text-xl font-bold mb-4">Détails de l'employé</h2>

    <div class="bg-white p-6 rounded shadow w-1/2">
        <p><strong>Nom :</strong> {{ $employe->nom }}</p>
        <p><strong>Prénom :</strong> {{ $employe->prenom }}</p>
        <p><strong>Email :</strong> {{ $employe->email }}</p>
        <p><strong>Poste :</strong> {{ $employe->poste }}</p>
        <p><strong>Salaire :</strong> {{ number_format($employe->salaire, 2, ',', ' ') }} €</p>
        <p><strong>Date d'embauche :</strong> {{ $employe->date_embauche->format('d/m/Y') }}</p>

        @if($employe->photo)
            <div class="mt-4">
                <strong>Photo :</strong><br>
                <img src="{{ asset('storage/photos/' . $employe->photo) }}" 
                     alt="Photo de {{ $employe->nom }}" 
                     class="w-32 h-32 rounded object-cover">
            </div>
        @endif
    </div>

    <div class="mt-6 space-x-2">
        <a href="{{ route('admin.employes.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded">⬅ Retour</a>
        <a href="{{ route('admin.employes.edit', $employe) }}" class="bg-yellow-500 text-white px-4 py-2 rounded">✏ Modifier</a>
    </div>
@endsection
