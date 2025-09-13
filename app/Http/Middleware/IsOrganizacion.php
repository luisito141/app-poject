<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsOrganizacion
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'organizacion') {
            return $next($request);
        }

        abort(403, 'No tienes permiso para acceder a esta página.');
    }
}

