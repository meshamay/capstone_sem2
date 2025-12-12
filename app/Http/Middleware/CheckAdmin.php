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
        // 1. Check if the user is logged in
        if (Auth::check()) {
            $user = Auth::user();
            
            // 2. Define allowed types (Removed 'staff' and duplicate variations)
            // We keep 'admin' and 'super admin' based on your database values.
            $allowedTypes = ['admin', 'super admin', 'super_admin'];

            // Normalize user values to lowercase for comparison
            $userType = strtolower($user->user_type ?? '');
            $userRole = strtolower($user->role ?? '');

            // 3. Check BOTH columns (user_type OR role)
            // This ensures access is granted if the permitted role is in EITHER column.
            if (in_array($userType, $allowedTypes) || in_array($userRole, $allowedTypes)) {
                return $next($request);
            }
        }

        // 4. If not allowed, send them home
        return redirect()->route('home')->with('error', 'Unauthorized access.');
    }
}