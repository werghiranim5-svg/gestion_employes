<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\DemandeConge;
use Illuminate\Support\Facades\Auth;

class DemandeCongeController extends Controller
{
    // Liste complète des demandes du manager
    public function index()
    {
        $managerId = Auth::id();

        $demandes = DemandeConge::with('employe.user')
            ->whereHas('employe', fn($q) => $q->where('manager_id', $managerId))
            ->latest()
            ->paginate(10);

        return view('manager.demandes.index', compact('demandes'));
    }

    // Détail d'une demande
    public function show(DemandeConge $demande)
    {
        $this->authorizeAction($demande);

        return view('manager.demandes.show', compact('demande'));
    }

    // Valider une demande
   public function valider(DemandeConge $demande)
{
    $this->authorizeAction($demande);

    // On met à jour le statut de la demande
    $demande->update(['statut' => 'valide']);

    // Ensuite on crée une entrée dans la table "conges"
    \App\Models\Conge::create([
        'employe_id' => $demande->employe_id,
        'date_debut' => $demande->date_debut,
        'date_fin'   => $demande->date_fin,
        'type'       => $demande->type,
        'statut'     => 'valide',
    ]);

    return redirect()->back()->with('success', 'Demande validée et ajoutée aux congés ✅');
}

    // Refuser une demande
    public function refuser(DemandeConge $demande)
    {
        $this->authorizeAction($demande);

        $demande->update(['statut' => 'refuse']);

        return redirect()->back()->with('error', 'Demande refusée ❌');
    }

    // Vérifie que le manager est responsable
    protected function authorizeAction(DemandeConge $demande)
    {
        $managerId = Auth::id();

        if ($demande->employe->manager_id !== $managerId) {
            abort(403, "Action non autorisée.");
        }
    }
}
