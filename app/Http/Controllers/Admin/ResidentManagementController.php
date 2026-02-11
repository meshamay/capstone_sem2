<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\UserRegistrationApproved;
use App\Notifications\UserRegistrationRejected;
use Illuminate\Http\Request;

class ResidentManagementController extends Controller
{
    /**
     * Display the list of residents with filtering and statistics.
     */
    public function index(Request $request)
    {
        
        $totalResidents = User::where('user_type', 'resident')->count();
        $maleCount      = User::where('user_type', 'resident')->where('gender', 'Male')->count();
        $femaleCount    = User::where('user_type', 'resident')->where('gender', 'Female')->count();
        $archivedCount  = User::where('user_type', 'resident')->where('status', 'archived')->count();

        $query = User::where('user_type', 'resident');

        if ($request->has('search') && $request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('resident_id', 'LIKE', "%{$search}%");
            });
        }

        if ($request->has('gender') && $request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->has('status') && $request->filled('status')) {
            $query->whereRaw('LOWER(status) = ?', [strtolower($request->status)]);
        }


        $users = $query->latest()->paginate(10)->withQueryString();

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
        $user->notify(new UserRegistrationApproved($user));
        return back()->with('success', 'User accepted successfully. Approval email sent.');
    }

    /**
     * Approve a user.
     */
    public function approve(User $user)
    {
        $user->update(['status' => 'approved']);
        $user->notify(new UserRegistrationApproved($user));
        return back()->with('success', 'User approved successfully. Approval email sent.');
    }

    /**
     * Reject a user.
     */
    public function reject(Request $request, User $user)
    {
        $reason = $request->input('reason');
        $user->update(['status' => 'reject']);
        $user->notify(new UserRegistrationRejected($user, $reason));
        return back()->with('success', 'User registration rejected. Rejection email sent.');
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