@extends('layouts.app')

@section('title', 'Modifier un Manager')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-lg">
    <h1 class="text-3xl font-bold mb-6">Modifier un Manager</h1>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.managers.update', $manager->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label class="block mb-2 font-semibold" for="nom">Nom</label>
        <input type="text" name="nom" id="nom" value="{{ old('nom', $manager->nom) }}" class="w-full border rounded px-3 py-2 mb-4" required>

        <label class="block mb-2 font-semibold" for="prenom">Prénom</label>
        <input type="text" name="prenom" id="prenom" value="{{ old('prenom', $manager->prenom) }}" class="w-full border rounded px-3 py-2 mb-4" required>

        <label class="block mb-2 font-semibold" for="email">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email', $manager->email) }}" class="w-full border rounded px-3 py-2 mb-4" required>
       

        <label class="block mb-2 font-semibold" for="departement">departement</label>
        <input type="text" name="departement" id="departement" value="{{ old('departement', $manager->departement) }}" class="w-full border rounded px-3 py-2 mb-4">

        

        <label class="block mb-2 font-semibold" for="password">Mot de passe (laisser vide pour ne pas changer)</label>
        <input type="password" name="password" id="password" class="w-full border rounded px-3 py-2 mb-4" autocomplete="new-password">

        <label class="block mb-6 font-semibold" for="password_confirmation">Confirmer le mot de passe</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full border rounded px-3 py-2 mb-6" autocomplete="new-password">

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Enregistrer
        </button>
        <a href="{{ route('admin.managers.index') }}" class="ml-4 text-gray-600 hover:underline">Annuler</a>
    </form>
</div>
@endsection
