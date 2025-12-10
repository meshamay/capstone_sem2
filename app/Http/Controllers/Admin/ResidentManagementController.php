<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ResidentManagementController extends Controller
{
    /**
     * Display the list of residents with filtering and statistics.
     */
    public function index(Request $request)
    {
        // 1. Calculate Stats (Counts for the Cards)
        // We use 'user_type' => 'resident' to ensure we don't count admins/staff
        $totalResidents = User::where('user_type', 'resident')->count();
        $maleCount      = User::where('user_type', 'resident')->where('gender', 'Male')->count();
        $femaleCount    = User::where('user_type', 'resident')->where('gender', 'Female')->count();
        $archivedCount  = User::where('user_type', 'resident')->where('status', 'archived')->count();

        // 2. Start the Database Query
        $query = User::where('user_type', 'resident');

        // --- SEARCH FILTER ---
        if ($request->has('search') && $request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('resident_id', 'LIKE', "%{$search}%");
            });
        }

        // --- GENDER FILTER ---
        if ($request->has('gender') && $request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // --- STATUS FILTER ---
        if ($request->has('status') && $request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 3. Fetch Data (Paginated)
        // withQueryString() ensures filters are kept when you click "Next Page"
        $users = $query->latest()->paginate(10)->withQueryString();

        // 4. Return to View
        return view('admin.users.index', compact(
            'users',
            'totalResidents',
            'maleCount',
            'femaleCount',
            'archivedCount'
        ));
    }

    /**
     * Display the specified user profile (The "View" Button).
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Accept a user (Fixes the BadMethodCallException).
     * This method handles the route: /admin/users/{id}/accept
     */
    public function accept(User $user)
    {
        $user->update(['status' => 'approved']); // or 'active' depending on your logic
        return back()->with('success', 'User accepted successfully.');
    }

    /**
     * Approve a user.
     */
    public function approve(User $user)
    {
        $user->update(['status' => 'approved']);
        return back()->with('success', 'User approved successfully.');
    }

    /**
     * Reject a user.
     */
    public function reject(User $user)
    {
        $user->update(['status' => 'reject']);
        return back()->with('success', 'User registration rejected.');
    }

    /**
     * Archive a user (Change status to 'archived').
     */
    public function archive(User $user)
    {
        $user->update(['status' => 'archived']);
        return back()->with('success', 'User archived successfully.');
    }

    /**
     * Permanently delete a user.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}