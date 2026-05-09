<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is logged in AND is an admin
        if (!Auth::check() || !Auth::user()->is_admin) {
            // If not, throw a 403 Forbidden error
            abort(403, 'Unauthorized action. Admins only.');
        }

        return $next($request);
    }
}
