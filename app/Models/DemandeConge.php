<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandeConge extends Model
{
    use HasFactory;

    // Indiquer la table exacte (pluriel)
    protected $table = 'demandes_conges';

    protected $fillable = ['employe_id', 'date_debut', 'date_fin', 'statut', 'motif'];

    public function employe()
    {
        return $this->belongsTo(Employe::class,'employe_id');
    }
}
