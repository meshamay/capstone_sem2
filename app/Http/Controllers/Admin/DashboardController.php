<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DocumentRequest;
// use App\Models\Complaint; // Add this when you create the Complaint model

class DashboardController extends Controller
{
    /**
     * Secure the controller
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('check.admin');
    }

    /**
     * Show the application dashboard.
     */
    public function index()
    {
        // 1. Data for Stat Cards (matching your UI)
        $totalUsers = User::where('user_type', 'resident')->count();
        $totalRequests = DocumentRequest::count();
        $totalComplaints = 0; // Placeholder until Complaint model is built
        $totalCompleted = DocumentRequest::where('status', 'completed')->count(); 
        
        // 2. Data for the Recent Activity Table
        $recentActivity = DocumentRequest::with('resident:id,first_name,last_name') // Eager load the resident's name
                                ->orderBy('created_at', 'desc') // Get newest first
                                ->paginate(10); // Get 10 items per page

        // 3. Return the dashboard view and pass all the data to it
        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalRequests' => $totalRequests,
            'totalComplaints' => $totalComplaints,
            'totalCompleted' => $totalCompleted,
            'recentActivity' => $recentActivity
        ]);
    }
}