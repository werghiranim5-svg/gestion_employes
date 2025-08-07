<?php

namespace App\Http\Controllers\Employe;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\DemandeConge;

class CongeController extends Controller
{
    public function index()
    {
        $conges = DemandeConge::where('employe_id', Auth::id())->get();
        return view('employe.demandes.index', compact('conges'));
    }
}

