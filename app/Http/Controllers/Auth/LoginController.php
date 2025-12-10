<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Display the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request to the application.
     */
    public function login(Request $request)
    {
        // 1. Validate Input
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginType = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // 2. Attempt Login
        if (Auth::attempt([$loginType => $credentials['username'], 'password' => $credentials['password']])) {

            $user = Auth::user();

            // --- START OF MODIFICATION ---

            // Check if user is an Admin or Super Admin
            // We check 'user_type' AND 'role' just to be safe, based on your previous messages.
            $isAdmin = in_array($user->user_type, ['admin', 'super admin', 'superadmin']) || 
                       in_array($user->role, ['admin', 'super admin', 'superadmin']);

            // 3. Check Status
            // Logic: If they are NOT an admin, check if their status is valid.
            // We now accept 'approved' OR 'Active'.
            if (!$isAdmin && $user->status !== 'approved' && $user->status !== 'Active') {
                
                Auth::logout();

                // Detailed error messages
                $errorMessage = match ($user->status) {
                    'pending' => 'Your account is pending admin approval. You cannot log in yet.',
                    'reject', 'rejected'  => 'Your registration was rejected. Please contact the administrator.',
                    'archived' => 'This account has been archived.',
                    default   => 'This account is not active (Status: ' . $user->status . '). Please contact an administrator.'
                };

                return back()->withErrors(['username' => $errorMessage])->onlyInput('username');
            }

            // --- END OF MODIFICATION ---

            $request->session()->regenerate();

            // 4. Redirect Logic
            // Check for 'admin' OR 'super admin'
            if (in_array($user->user_type, ['admin', 'super admin', 'superadmin']) || 
                in_array($user->role, ['admin', 'super admin', 'superadmin'])) {
                
                // FORCE redirect to the admin dashboard
                return redirect()->route('admin.dashboard');
            }

            // Regular Users (Residents) go to Home
            return redirect()->route('home');
        }

        // Login Failed
        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}