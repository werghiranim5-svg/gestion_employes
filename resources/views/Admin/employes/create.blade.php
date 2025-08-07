@extends('layouts.app')

@section('title', 'Ajouter un employé')

@section('content')
<div class="container mx-auto px-6 py-6">
    <h2 class="text-2xl font-bold mb-6">Ajouter un employé</h2>

    {{-- Messages d'erreurs --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul class="list-disc pl-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.employes.store') }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input type="text" name="nom" placeholder="Nom" value="{{ old('nom') }}" required
                class="w-full p-2 border rounded" />

            <input type="text" name="prenom" placeholder="Prénom" value="{{ old('prenom') }}" required
                class="w-full p-2 border rounded" />

            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required
                class="w-full p-2 border rounded" />

            <input type="password" name="password" placeholder="Mot de passe" required
                class="w-full p-2 border rounded" />

            <input type="password" name="password_confirmation" placeholder="Confirmer mot de passe" required
                class="w-full p-2 border rounded" />

            <input type="number" step="0.01" name="salaire" placeholder="Salaire" value="{{ old('salaire') }}" required
                class="w-full p-2 border rounded" />

            <input type="text" name="departement" placeholder="Département" value="{{ old('departement') }}" required
                class="w-full p-2 border rounded" />

            <input type="text" name="poste" placeholder="Poste" value="{{ old('poste') }}" required
                class="w-full p-2 border rounded" />

            <input type="date" name="date_embauche" value="{{ old('date_embauche') }}" required
                class="w-full p-2 border rounded" />
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Créer
            </button>
            <a href="{{ route('admin.employes.index') }}" class="ml-2 text-gray-600 hover:underline">Annuler</a>
        </div>
    </form>
</div>
@endsection
