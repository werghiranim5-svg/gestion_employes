<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

// Models et policies ici
use App\Models\Conge;
use App\Policies\CongePolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // Lier le modèle Conge à la policy
        Conge::class => CongePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
   {
    
 }
}
