<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeController extends Controller
{
    public function dashboard()
    {
        $employe = Auth::user(); // ➤ récupère l'employé connecté

        return view('employe.dashboard', compact('employe')); // ➤ passe à la vue
    }
}
