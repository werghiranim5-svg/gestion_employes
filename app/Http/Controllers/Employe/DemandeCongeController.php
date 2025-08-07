<?php

namespace App\Http\Controllers\Employe;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DemandeConge;

class DemandeCongeController extends Controller
{
    // Liste des demandes de congés de l'employé connecté
    public function index()
    {
        $employeId = Auth::user()->employe->id;

        $demandes = DemandeConge::where('employe_id', $employeId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('employe.demandes.index', compact('demandes'));
    }

    // Formulaire de création
    public function create()
    {
        return view('employe.demandes.create');
    }

    // Enregistrer une demande
    public function store(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date',
            'date_fin'   => 'required|date|after_or_equal:date_debut',
            'motif'      => 'required|string|max:255',
        ]);

        $employeId = Auth::user()->employe->id;

        DemandeConge::create([
            'employe_id' => $employeId,
            'date_debut' => $request->date_debut,
            'date_fin'   => $request->date_fin,
            'motif'      => $request->motif,
            'statut'     => 'en attente',
        ]);

        return redirect()->route('employe.demandes.index')
            ->with('success', 'Demande de congé créée avec succès !');
    }

    // Détail d'une demande
    public function show($id)
    {
        $employeId = Auth::user()->employe->id;

        $demande = DemandeConge::where('employe_id', $employeId)
            ->findOrFail($id);

        return view('employe.demandes.show', compact('demande'));
    }
}
