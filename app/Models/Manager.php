<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // si manager peut se connecter
use Illuminate\Notifications\Notifiable;

class Manager extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'managers';

    protected $fillable = ['nom', 'prenom','email', 'password','departement']; // adapte selon ta table

    protected $hidden = ['password', 'remember_token'];

    // Relation : un manager a plusieurs employés
    public function employes()
    {
        return $this->hasMany(Employe::class,'manager_id');
    }

   



} 
