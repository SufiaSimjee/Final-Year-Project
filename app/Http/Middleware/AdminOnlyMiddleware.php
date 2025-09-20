<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminOnlyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in and has role 'admin'
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request); // allow
        }

        // If not admin, deny access
        abort(403, 'Unauthorized.'); 
    }
}
