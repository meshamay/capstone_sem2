<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ResidentManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('check.admin');
    }

    public function index(Request $request)
    {
        // 1. Fetch Stats for your Cards
        $stats = [
            'totalResidents' => User::where('user_type', 'resident')->count(),
            'totalMale' => User::where('user_type', 'resident')->where('gender', 'Male')->count(),
            'totalFemale' => User::where('user_type', 'resident')->where('gender', 'Female')->count(),
            'totalArchived' => User::where('user_type', 'resident')->where('status', 'archived')->count(),
        ];

        // 2. Fetch the Users for the Table
        $query = User::query()->where('user_type', 'resident');

        // Optional: Search & Filter Logic
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'LIKE', "%{$request->search}%")
                    ->orWhere('last_name', 'LIKE', "%{$request->search}%")
                    ->orWhere('resident_id', 'LIKE', "%{$request->search}%");
            });
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->gender) {
            $query->where('gender', $request->gender);
        }

        // Sort: Pending users first, then newest
        $users = $query->orderByRaw("FIELD(status, 'pending', 'accepted', 'archived')")
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users', 'stats'));
    }

    // --- ACTIONS ---

    public function accept($id)
    {
        User::where('id', $id)->update(['status' => 'accepted']);
        return redirect()->back()->with('success', 'Resident approved successfully.');
    }

    public function archive($id)
    {
        User::where('id', $id)->update(['status' => 'archived']);
        return redirect()->back()->with('success', 'Resident archived successfully.');
    }

    public function destroy($id)
    {
        User::destroy($id);
        return redirect()->back()->with('success', 'Resident registration rejected.');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }
}
