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
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginType = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$loginType => $credentials['username'], 'password' => $credentials['password']])) {
            
            $user = Auth::user();

            // Check if user is 'accepted'
            if ($user->status !== 'accepted') {
                Auth::logout();
                $errorMessage = ($user->status === 'pending')
                    ? 'Your account is pending admin approval. You cannot log in yet.'
                    : 'This account is not active. Please contact an administrator.';
                
                return back()->withErrors(['username' => $errorMessage])->onlyInput('username');
            }

            $request->session()->regenerate();

            // Check for admin or super admin
            if (in_array($user->user_type, ['admin', 'super admin'])) {
                
                // *** THE FIX ***
                // Force redirect to the admin dashboard, ignoring the 'intended' URL.
                return redirect()->route('admin.dashboard');

            } else {
                // Regular users go to 'home'
                return redirect()->route('home');
            }
        }

        // Failed login
        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}