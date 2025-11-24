<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResidentManagementController extends Controller
{
    /**
     * ---------------------------------------------------------
     * CONSTRUCTOR (SECURITY)
     * ---------------------------------------------------------
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('check.admin'); 
    }

    /**
     * Display the blade view for the Users page.
     * This is the function that returns your HTML page.
     */
    public function showUsersPage()
    {
        return view('admin.users.index'); // This loads your 'index.blade.php' file
    }

    //---------------------------------------------------------
    //  INDEX (API - LISTING USERS & STATS)
    //---------------------------------------------------------
    public function index(Request $request)
    {
        // --- 1. Data for Stat Cards (from your UI) ---
        $totalResidents = User::where('user_type', 'resident')->count();
        $totalMale = User::where('user_type', 'resident')->where('gender', 'Male')->count();
        $totalFemale = User::where('user_type', 'resident')->where('gender', 'Female')->count();
        $totalArchived = User::where('user_type', 'resident')->where('status', 'archived')->count();

        // --- 2. Data for Table (with Filters) ---
        $query = User::query();

        // Apply status filter
        if ($request->query('status')) {
            $query->where('status', $request->query('status'));
        }
        
        // Apply gender filter
        if ($request->query('gender')) {
            $query->where('gender', $request->query('gender'));
        }
        
        // Apply search filter
        if ($request->query('search')) {
            $search = $request->query('search');
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                  ->orWhere('last_name', 'LIKE', "%{$search}%")
                  ->orWhere('resident_id', 'LIKE', "%{$search}%");
            });
        }

        // Get paginated users
        $users = $query->latest()->paginate(10); 
        
        // --- 3. Return all data as JSON ---
        return response()->json([
            'stats' => [
                'totalResidents' => $totalResidents,
                'totalMale' => $totalMale,
                'totalFemale' => $totalFemale,
                'totalArchived' => $totalArchived
            ],
            'users' => $users->items(),
            'pagination' => [
                'total' => $users->total(),
                'per_page' => $users->perPage(),
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
            ]
        ]);
    }

    //---------------------------------------------------------
    //  SHOW (API - VIEW ACTION - Blue Eye Icon)
    //---------------------------------------------------------
    public function show(User $user)
    {
        // Returns the full user object including all details for the view modal
        return response()->json($user);
    }
    
    //---------------------------------------------------------
    //  ACCEPT (API - ACCEPT ACTION - Green Check Icon)
    //---------------------------------------------------------
    public function accept(User $user)
    {
        if ($user->status === 'accepted') {
            return response()->json(['message' => 'User is already accepted.'], 400); 
        }

        $user->status = 'accepted';
        $user->save();

        return response()->json([
            'message' => "Resident {$user->resident_id} has been successfully accepted and can now log in.",
            'user' => $user
        ]);
    }

    //---------------------------------------------------------
    //  ARCHIVE (API - ARCHIVE ACTION - Yellow Folder Icon)
    //---------------------------------------------------------
    public function archive(User $user)
    {
        if ($user->status === 'archived') {
            return response()->json(['message' => 'User is already archived.'], 400); 
        }
        
        $user->status = 'archived';
        $user->save();

        return response()->json([
            'message' => "Resident {$user->resident_id}'s account has been successfully archived.",
            'user' => $user
        ]);
    }

    //---------------------------------------------------------
    //  DESTROY (API - DELETE/REJECT ACTION - Red X Icon)
    //---------------------------------------------------------
    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'message' => "Resident {$user->resident_id}'s registration has been permanently rejected and deleted.",
        ]);
    }
}