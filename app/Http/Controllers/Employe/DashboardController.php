<?php
namespace App\Http\Controllers\Employe;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Charger les congés de l'employé (supposons une relation "conges" sur User)
        $conges = $user->conges()->latest()->take(5)->get();

        // Charger les notifications récentes (exemple simplifié)


        return view('employe.dashboard', compact('user', 'conges'));
    }
}
