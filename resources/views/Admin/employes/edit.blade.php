@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto mt-6">
        <h1 class="text-xl font-bold mb-4">Modifier un employé</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>- {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.employes.update', $employe->id) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="text" name="nom" placeholder="Nom" value="{{ old('nom', $employe->nom) }}" required class="w-full p-2 border rounded mb-2" />

            <input type="text" name="prenom" placeholder="Prénom" value="{{ old('prenom', $employe->prenom) }}" required class="w-full p-2 border rounded mb-2" />

            <input type="email" name="email" placeholder="Email" value="{{ old('email', $employe->email) }}" required class="w-full p-2 border rounded mb-2" />

            <input type="text" name="poste" placeholder="Poste" value="{{ old('poste', $employe->poste) }}" required class="w-full p-2 border rounded mb-2" />

            <input type="number" step="0.01" name="salaire" placeholder="Salaire" value="{{ old('salaire', $employe->salaire) }}" required class="w-full p-2 border rounded mb-2" />

            <input type="text" name="departement" placeholder="Département" value="{{ old('departement', $employe->departement) }}" required class="w-full p-2 border rounded mb-2" />

            <input type="date" name="date_embauche" placeholder="Date d'embauche" value="{{ old('date_embauche', $employe->date_embauche) }}" required class="w-full p-2 border rounded mb-2" />

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                Mettre à jour
            </button>
            <a href="{{ route('admin.employes.index') }}" class="ml-2 text-gray-600 hover:underline">
                Annuler
            </a>
        </form>
    </div>
@endsection
