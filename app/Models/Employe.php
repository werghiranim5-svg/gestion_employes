<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'manager_id',   // 🔹 on ajoute la relation avec le manager
        'nom',
        'prenom',
        'email',
        'password',
        'departement',
        'poste',
        'salaire',
        'date_embauche',
        'photo',
    ];

    protected $casts = [
        'date_embauche' => 'date',
    ];

    // Relation vers le User employé
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation vers le manager (qui est aussi un User)
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    // Demandes de congés
    public function demandesConges()
    {
        return $this->hasMany(DemandeConge::class);
    }
}
