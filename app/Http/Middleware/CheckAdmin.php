<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the user is authenticated and if their user_type is 'admin' or 'super_admin'
        if (Auth::check() && in_array(Auth::user()->user_type, ['admin', 'super admin'])) {
            // If they are an admin, allow them to proceed to the requested page
            return $next($request);
        }

        // If they are not an admin, redirect them to the user homepage
        return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
    }
}