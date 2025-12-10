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
            
            // 2. Define allowed types 
            // Added 'superadmin' (no space) to cover both spelling variations
            $allowedTypes = ['staff', 'admin', 'super admin', 'superadmin'];

            // 3. Check if the user's type is in the allowed list
            if (in_array(Auth::user()->user_type, $allowedTypes)) {
                return $next($request);
            }
        }

        // 4. If not allowed (e.g. they are a 'resident'), send them home
        return redirect()->route('home')->with('error', 'Unauthorized access.');
    }
}