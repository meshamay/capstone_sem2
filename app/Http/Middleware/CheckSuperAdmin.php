<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSuperAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Check if the user is logged in
        if (Auth::check()) {
            $user = Auth::user();
            
            // 2. Define allowed types (Only Super Admin variations)
            $allowedTypes = ['super admin', 'super_admin'];

            // Normalize user values to lowercase for comparison
            $userType = strtolower($user->user_type ?? '');
            $userRole = strtolower($user->role ?? '');

            // 3. Check BOTH columns (user_type OR role)
            if (in_array($userType, $allowedTypes) || in_array($userRole, $allowedTypes)) {
                return $next($request);
            }
        }

        // 4. If not allowed, send them home
        return redirect()->route('home')->with('error', 'Unauthorized access. Super Admin privileges required.');
    }
}