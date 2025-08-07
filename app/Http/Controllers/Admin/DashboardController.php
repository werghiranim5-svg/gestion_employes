<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Employe;
use App\Models\DemandeConge;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Accès refusé.');
        }

        
        $totalEmployes = Employe::where('role', 'employe')->count();
        $totalManagers = Employe::where('role', 'manager')->count();
        $salairesTotal = Employe::sum('salaire');

        
        $nouveauxEmployes = Employe::where('role', 'employe')
            ->whereMonth('created_at', now()->month)
            ->count();

        
        $evolutionEmployes = Employe::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as mois"),
                DB::raw('COUNT(*) as total')
            )
            ->where('role', 'employe')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('mois')
            ->orderBy('mois')
            ->get();

        
        $repartitionPoste = Employe::select('poste', DB::raw('COUNT(*) as total'))
            ->where('role', 'employe')
            ->groupBy('poste')
            ->get();

        
        $congesEnAttente = DemandeConge::where('statut', 'en_attente')->count();

        return view('admin.dashboard', compact(
            'totalEmployes',
            'totalManagers',
            'salairesTotal',
            'nouveauxEmployes',
            'evolutionEmployes',
            'repartitionPoste',
            'congesEnAttente' 
        ));
    }
}
