<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Notifications\AdminLoginNotification;
use App\Notifications\UserLoginNotification;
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

            // --- USER TYPE AND STATUS CHECK ---
            
            // Define all admin/staff roles
            $adminRoles = ['admin', 'super admin',];

            // Check if user is an Admin/Staff based on both user_type and role fields
            $isAdmin = in_array($user->user_type, $adminRoles) || 
                       in_array($user->role, $adminRoles);

            // 3. Check Status (Only for non-admin users)
            // Logic: If they are NOT an admin, check if their status is 'approved' OR 'Active'.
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

            // --- END OF USER TYPE AND STATUS CHECK ---

            $request->session()->regenerate();

            // Send login notification
            $user = Auth::user();
            if ($isAdmin) {
                $user->notify(new AdminLoginNotification());
            } else {
                $user->notify(new UserLoginNotification());
            }

            // 4. Redirect Logic
            // If the user is an admin/staff, redirect them to the admin dashboard.
            if ($isAdmin) {
                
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