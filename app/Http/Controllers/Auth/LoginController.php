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
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginType = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$loginType => $credentials['username'], 'password' => $credentials['password']])) {

            $user = Auth::user();

            
            $adminRoles = ['admin', 'super admin',];

            $isAdmin = in_array($user->user_type, $adminRoles) || 
                       in_array($user->role, $adminRoles);

           
            if (!$isAdmin && $user->status !== 'approved' && $user->status !== 'Active') {
                
                Auth::logout();

                $errorMessage = match ($user->status) {
                    'pending' => 'Your account is pending admin approval. You cannot log in yet.',
                    'reject', 'rejected'  => 'Your registration was rejected. Please contact the administrator.',
                    'archived' => 'This account has been archived.',
                    default   => 'This account is not active (Status: ' . $user->status . '). Please contact an administrator.'
                };

                return back()->withErrors(['username' => $errorMessage])->onlyInput('username');
            }


            $request->session()->regenerate();

            $user = Auth::user();
            if ($isAdmin) {
                $user->notify(new AdminLoginNotification());
            } else {
                $user->notify(new UserLoginNotification());
            }

            
            if ($isAdmin) {
                
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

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