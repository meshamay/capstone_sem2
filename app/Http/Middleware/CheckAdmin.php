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
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            
            
            $allowedTypes = ['admin', 'super admin', 'super_admin'];

            $userType = strtolower($user->user_type ?? '');
            $userRole = strtolower($user->role ?? '');

            
            if (in_array($userType, $allowedTypes) || in_array($userRole, $allowedTypes)) {
                return $next($request);
            }
        }

        return redirect()->route('home')->with('error', 'Unauthorized access.');
    }
}