<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conge extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_debut',
        'date_fin',
        'motif',
        'statut',
        'user_id', // ou employe_id selon ton design
    ];

    public function employe()
    {
        return $this->belongsTo(User::class, 'employe_id'); // adapte si nécessaire
    }
}
