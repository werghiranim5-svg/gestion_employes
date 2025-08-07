<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();
                
                // Rediriger selon le rôle
                if ($user->role === 'admin') {
                    return redirect()->route('admin.dashboard');
                } elseif ($user->role === 'manager') {
                    return redirect()->route('manager.dashboard');
                } elseif ($user->role === 'employe') {
                    return redirect()->route('employe.dashboard');
                } else {
                    Auth::logout();
                    return redirect('/login');
                }
            }
        }

        return $next($request);
    }
}
