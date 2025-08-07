@extends('layouts.app')

@section('title', 'Nouvelle demande de congé')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-lg">
    <h1 class="text-2xl font-bold mb-6">Nouvelle demande de congé</h1>

    <form action="{{ route('employe.demandes.store') }}" method="POST" class="bg-white shadow rounded p-6">
        @csrf

        <div class="mb-4">
            <label for="date_debut" class="block text-gray-700 font-semibold mb-2">Date de début</label>
            <input type="date" name="date_debut" id="date_debut" value="{{ old('date_debut') }}"
                class="w-full border rounded px-3 py-2 @error('date_debut') border-red-500 @enderror" required>
            @error('date_debut')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="date_fin" class="block text-gray-700 font-semibold mb-2">Date de fin</label>
            <input type="date" name="date_fin" id="date_fin" value="{{ old('date_fin') }}"
                class="w-full border rounded px-3 py-2 @error('date_fin') border-red-500 @enderror" required>
            @error('date_fin')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="motif" class="block text-gray-700 font-semibold mb-2">Motif</label>
            <textarea name="motif" id="motif" rows="3"
                class="w-full border rounded px-3 py-2 @error('motif') border-red-500 @enderror" required>{{ old('motif') }}</textarea>
            @error('motif')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Envoyer la demande
            </button>
            <a href="{{ route('employe.demandes.index') }}" class="ml-4 text-gray-600 hover:underline">Annuler</a>
        </div>
    </form>
</div>
@endsection
