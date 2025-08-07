<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\DemandeConge;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        ($managerId = Auth::id());

        $demandesEnAttente = DemandeConge::where('statut', 'en attente')
            ->whereHas('employe', fn($q) => $q->where('manager_id', $managerId))
            ->count();

        // Correspond à "Demandes validées" (total toutes périodes)
        $demandesValidees = DemandeConge::where('statut', 'valide')
            ->whereHas('employe', fn($q) => $q->where('manager_id', $managerId))
            ->count();

        // Correspond à "Demandes refusées" (total toutes périodes)
        $demandesRefusees = DemandeConge::where('statut', 'refuse')
            ->whereHas('employe', fn($q) => $q->where('manager_id', $managerId))
            ->count();

        $dernieresDemandes = DemandeConge::with('employe.user')
            ->where('statut', 'en attente')
            ->whereHas('employe', fn($q) => $q->where('manager_id', $managerId))
            ->latest()
            ->take(5)
            ->get();
             

        return view('manager.dashboard', compact(
            'demandesEnAttente',
            'demandesValidees',
            'demandesRefusees',
            'dernieresDemandes'
        ));
    }
}
