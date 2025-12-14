<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function __construct()
    {
        // Ensure only superadmin can access
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            $allowed = ['superadmin', 'super admin', 'super_admin'];

            if (!in_array(strtolower($user->user_type ?? ''), $allowed) && !in_array(strtolower($user->role ?? ''), $allowed)) {
                abort(403, 'Unauthorized. Only superadmin can manage staff.');
            }
            return $next($request);
        });
    }

    /**
     * Display a listing of admin staff.
     */
    public function index()
    {
        $staff = User::where('user_type', 'admin')->get();
        return view('admin.staffs.index', compact('staff'));
    }

    /**
     * Show the form for creating a new admin staff.
     */
    public function create()
    {
        return view('admin.staffs.create');
    }

    /**
     * Display the specified staff member.
     */
    public function show(User $staff)
    {
        return view('admin.staffs.show', compact('staff'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'suffix' => 'nullable|string|max:10',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,superadmin',
        ]);

        User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'middle_name' => $request->middle_name,
            'suffix' => $request->suffix,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_type' => 'admin',
            'role' => $request->role,
            'status' => 'approved',
            'gender' => 'Male', // Default
            'age' => 25, // Default
            'civil_status' => 'Single', // Default
            'birthdate' => now()->subYears(25)->toDateString(), // Default
            'place_of_birth' => 'Unknown', // Default
            'contact_number' => '0000000000', // Default
            'address' => 'Admin Address', // Default
        ]);

        return redirect()->route('admin.staffs.index')->with('success', 'Admin staff created successfully.');
    }
}
