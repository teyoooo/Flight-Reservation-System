<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

// class CheckRole
// {
//     /**
//      * Handle an incoming request.
//      *
//      * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
//      */
//     public function handle(Request $request, Closure $next): Response
//     {
//         return $next($request);
//     }
// }


class CheckRole
{
    public function handle($request, Closure $next, ...$roles)
    {
        // Check if the user is authenticated and if their role matches any of the specified roles
        if (Auth::check() && in_array(Auth::user()->role, $roles)) {
            return $next($request); // Proceed with the request
        }

        abort(403, 'Unauthorized action.'); // If the user is not authenticated or their role doesn't match, abort with a 403 error
    }
}