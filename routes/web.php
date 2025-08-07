<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Employe\DemandeCongeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ManagerController; // <-- Ajout ici
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\Employe\DashboardController as EmployeDashboardController;
use App\Http\Controllers\Admin\EmployeController as AdminEmployeController;
use App\Http\Controllers\Manager\EmployeController as ManagerEmployeController;
use App\Http\Controllers\Manager\DemandeCongeController as ManagerDemandeCongeController;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/redirect', function () {
    $user = Auth::user();
    if ($user->role === 'admin') {
        return redirect('/admin/dashboard');
    } elseif ($user->role === 'manager') {
        return redirect('/manager/dashboard');
    } else {
        return redirect('/employe/dashboard');
    }
})->middleware('auth');


// Espace Employé
Route::middleware(['auth'])->prefix('employe')->name('employe.')->group(function () {
    Route::get('/dashboard', [EmployeDashboardController::class, 'index'])->name('dashboard');

    Route::get('demandes', [DemandeCongeController::class, 'index'])->name('demandes.index');
    Route::get('demandes/create', [DemandeCongeController::class, 'create'])->name('demandes.create');
    Route::post('demandes', [DemandeCongeController::class, 'store'])->name('demandes.store');
    Route::get('demandes/{id}', [DemandeCongeController::class, 'show'])->name('demandes.show');
});


// Espace Manager
Route::middleware(['auth'])->prefix('manager')->name('manager.')->group(function () {
    
    // Dashboard Manager
    Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');

    // Gestion des demandes de congés
    Route::get('/demandes', [ManagerDemandeCongeController::class, 'index'])->name('demandes.index');
    Route::get('/demandes/{demande}', [ManagerDemandeCongeController::class, 'show'])->name('demandes.show');

    // Actions sur une demande (valider / refuser)
    Route::put('/demandes/{demande}/valider', [ManagerDemandeCongeController::class, 'valider'])->name('demandes.valider');
    Route::put('/demandes/{demande}/refuser', [ManagerDemandeCongeController::class, 'refuser'])->name('demandes.refuser');
});

// Espace Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('employes', AdminEmployeController::class);
    Route::resource('managers', ManagerController::class);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
// Auth (Breeze)
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
require __DIR__.'/auth.php';
