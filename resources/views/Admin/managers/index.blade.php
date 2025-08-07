@extends('layouts.app')

@section('title', 'Liste des Managers')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6">Liste des Managers</h1>

    <a href="{{ route('admin.managers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">Ajouter un manager</a>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full bg-white">
        <thead>
            <tr>
                <th class="py-2 px-4 border-b">Nom</th>
                <th class="py-2 px-4 border-b">Prénom</th>
                <th class="py-2 px-4 border-b">Email</th>
                <th class="py-2 px-4 border-b">Password</th>
                <th class="py-2 px-4 border-b">departement</th>
            </tr>
        </thead>
        <tbody>
            @foreach($managers as $manager)
            <tr>
                <td class="py-2 px-4 border-b">{{ $manager->nom }}</td>
                <td class="py-2 px-4 border-b">{{ $manager->prenom }}</td>
                <td class="py-2 px-4 border-b">{{ $manager->email }}</td>
                <td class="py-2 px-4 border-b">{{$manager->password}}</td>
                <td class="py-2 px-4 border-b">{{ $manager->departement}}</td>
                
                <td class="py-2 px-4 border-b">
                    <a href="{{ route('admin.managers.edit', $manager->id) }}" class="text-blue-600 hover:underline mr-2">Modifier</a>
                    <form action="{{ route('admin.managers.destroy', $manager->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Supprimer ce manager ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $managers->links() }}
    </div>
</div>
@endsection
