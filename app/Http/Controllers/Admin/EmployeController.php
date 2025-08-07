<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employe;
use Illuminate\Http\Request;

class EmployeController extends Controller
{
    // Affiche la liste des employés
    public function index()
    {
        $employes = Employe::all();
        return view('admin.employes.index', compact('employes'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        return view('admin.employes.create');
    }

    // Enregistre un nouvel employé en base
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:employes,email',
            'password' => 'required|string|min:8|confirmed',
            'salaire' => 'required|numeric',
            'poste' => 'required|string|max:255',
            'date_embauche' => 'required|date',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        Employe::create($validated);

        return redirect()->route('admin.employes.index')
                         ->with('success', 'Employé créé avec succès.');
    }

    // Affiche les détails d’un employé
    public function show(Employe $employe)
    {
        return view('admin.employes.show', compact('employe'));
    }

    // Affiche le formulaire d'édition
    public function edit(Employe $employe)
    {
        return view('admin.employes.edit', compact('employe'));
    }

    // Met à jour un employé existant
    public function update(Request $request, Employe $employe)
    {
        $rules = [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:employes,email,' . $employe->id,
            'salaire' => 'required|numeric',
            'poste' => 'required|string|max:255',
            'date_embauche' => 'required|date',
        ];

        // Si le mot de passe est fourni, on le valide
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8|confirmed';
        }

        $validated = $request->validate($rules);

        // Si password envoyé, on le hash
        if (isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            // Sinon on ne modifie pas le password
            unset($validated['password']);
        }

        $employe->update($validated);

        return redirect()->route('admin.employes.index')
                         ->with('success', 'Employé modifié avec succès.');
    }

    // Supprime un employé
    public function destroy(Employe $employe)
    {
        $employe->delete();

        return redirect()->route('admin.employes.index')
                         ->with('success', 'Employé supprimé avec succès.');
    }
}
