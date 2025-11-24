<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the users and statistics for the dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // --- 1. Fetch Statistics for the Cards ---
        $totalResidents = User::count();
        $maleCount      = User::where('gender', 'Male')->count();
        $femaleCount    = User::where('gender', 'Female')->count();
        // Assumes you have an 'archived' status or will be using soft deletes.
        // Let's count soft-deleted users for the archive count.
        $archivedCount  = User::onlyTrashed()->count();


        // --- 2. Fetch the User List for the Table ---
        // Using paginate is better than User::all() for large numbers of users.
        // It automatically creates "Next" and "Previous" page links.
        $users = User::latest()->paginate(10); // Get 10 latest registered users per page


        // --- 3. Load the View and Pass All Data to It ---
        // We use compact() here as a clean way to pass many variables.
        return view('admin.users.index', compact(
            'users',
            'totalResidents',
            'maleCount',
            'femaleCount',
            'archivedCount'
        ));
    }

    /**
     * Display the specified user's details.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\View\View
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Approve a user's registration.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approve(User $user)
    {
        $user->update(['status' => 'approved']);
        return redirect()->route('admin.users.index')->with('success', 'User approved successfully.');
    }

    /**
     * Archive a user (soft delete).
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function archive(User $user)
    {
        // This is the same as deleting, assuming you have SoftDeletes set up.
        $user->delete(); 
        return redirect()->route('admin.users.index')->with('success', 'User archived successfully.');
    }

    /**
     * Permanently delete a user.
     * Note: This method is now named archive() to match your previous logic.
     * If you want a permanent delete, you can create a new method for it.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(User $user)
    {
        $user->forceDelete(); // This will permanently delete the user.
        return redirect()->route('admin.users.index')->with('success', 'User permanently deleted successfully.');
    }

    /**
     * Restore an archived user.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function restore($id)
    {
        // Find the user in the trash and restore them.
        User::withTrashed()->find($id)->restore();
        return redirect()->route('admin.users.index')->with('success', 'User restored successfully.');
    }
}