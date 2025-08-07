<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [  // <-- propriété, pas méthode
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function employe()
    {
        return $this->hasOne(Employe::class);
    }

    public function manager()
    {
        return $this->hasOne(Manager::class);
    }

    public function conges(): HasMany
    {
        // Ici, 'employe_id' doit bien exister dans la table 'conges'
        return $this->hasMany(Conge::class, 'employe_id'); 
    }
}
