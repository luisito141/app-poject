<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticatedByRole
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            switch (Auth::user()->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'organizacion':
                    return redirect()->route('organizacion.dashboard');
                default:
                    return redirect('/'); // En caso de otros roles
            }
        }

        return $next($request);
    }
}

