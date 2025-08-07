<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manager;  // <<<<<<<<<<<<<< change ici
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ManagerController extends Controller
{
    // Affiche la liste paginée des managers
    public function index()
    {
        $managers = Manager::paginate(10);
        return view('admin.managers.index', compact('managers'));
    }

    // Affiche le formulaire de création d’un manager
    public function create()
    {
        return view('admin.managers.create');
    }

    // Stocke un nouveau manager
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:managers,email',
            'password' => 'required|string|min:6|confirmed',
            'departement' => 'nullable|string|max:100',
        ]);

        Manager::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'departement' => $request->departement,
        ]);

        return redirect()->route('admin.managers.index')->with('success', 'Manager ajouté avec succès.');
    }

    // Affiche le formulaire d’édition d’un manager
    public function edit($id)
    {
        $manager = Manager::findOrFail($id);
        return view('admin.managers.edit', compact('manager'));
    }

    // Met à jour un manager
    public function update(Request $request, $id)
    {
        $manager = Manager::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:managers,email,' . $manager->id,
            'password' => 'nullable|string|min:6|confirmed',
            'departement' => 'nullable|string|max:100',
        ]);

        $manager->nom = $request->nom;
        $manager->prenom = $request->prenom;
        $manager->email = $request->email;
        $manager->departement = $request->departement;

        if ($request->filled('password')) {
            $manager->password = Hash::make($request->password);
        }

        $manager->save();

        return redirect()->route('admin.managers.index')->with('success', 'Manager modifié avec succès.');
    }

    // Supprime un manager
    public function destroy($id)
    {
        $manager = Manager::findOrFail($id);
        $manager->delete();

        return redirect()->route('admin.managers.index')->with('success', 'Manager supprimé avec succès.');
    }
}
