@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6">Dashboard Admin</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white shadow rounded p-6">
            <h2>Total employés</h2>
            <p class="text-3xl font-bold">{{ $totalEmployes }}</p>
        </div>
        <div class="bg-white shadow rounded p-6">
            <h2>Total managers</h2>
            <p class="text-3xl font-bold">{{ $totalManagers }}</p>
        </div>
        <div class="bg-white shadow rounded p-6">
            <h2>Salaires totaux</h2>
            <p class="text-3xl font-bold">{{ number_format($salairesTotal, 2, ',', ' ') }} €</p>
        </div>
        <div class="bg-white shadow rounded p-6">
            <h2>Congés en attente</h2>
            <p class="text-3xl font-bold text-yellow-600">{{ $congesEnAttente }}</p>
        </div>
    </div>

    <div class="mb-6 space-x-4">
    <button onclick="location.href='{{ route('admin.employes.create') }}'" 
        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        Ajouter un nouvel employé
    </button>
   <button onclick="location.href='{{ route('admin.managers.create') }}'" 
    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
    Ajouter un manager
   </button>

</div>


    {{-- Ici tu peux ajouter graphiques d'évolution et répartition --}}
</div>
@endsection
