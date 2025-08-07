@extends('layouts.app')
@section('title', 'Liste des employés')
@section('content')
    <h2 class="text-xl font-bold mb-4">Employés</h2>

    <a href="{{ route('admin.employes.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Ajouter un employé</a>

    <table class="w-full bg-white rounded shadow">
    <thead>
        <tr>
            <th>Nom</th>
            <th>prenom</th>
            <th>email</th>
            <th>password</th>
            <th>poste</th>
            <th>salaire</th>
            <th>date_embauche</th>
            <th>photo</th>
            <th>departement</th>
            
        </tr>
    </thead>
    <tbody>
        @foreach ($employes as $employe)
        <tr>
            <td>{{ $employe->nom }} </td>
            <td>{{ $employe->prenom }}</td>
            <td>{{ $employe->email }}</td>
            <td>{{ $employe->password}}</td>
            <td>{{ $employe->poste }} </td>
            <td>{{ $employe->salaire}}</td>
            <td>{{ $employe->date_embauche}}</td>
            <td>{{ $employe->photo  }}</td>
            <td>{{ $employe->departement }}</td>

            <td>
                <a href="{{ route('admin.employes.show', $employe->id) }}" class="btn btn-info btn-sm">Voir</a>
                <a href="{{ route('admin.employes.edit', $employe->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('admin.employes.destroy', $employe->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Confirmer la suppression ?')" class="btn btn-danger btn-sm">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
