<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DocumentRequest;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('check.admin');
    }

    public function index()
    {
        // 1. Data for Stat Cards
        $totalUsers = User::where('user_type', 'resident')->count();
        $totalRequests = DocumentRequest::count();
        $totalComplaints = 0;
        $totalCompleted = DocumentRequest::where('status', 'completed')->count();

        // 2. Data for Recent Activity
        $recentActivity = DocumentRequest::with('resident:id,first_name,last_name')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // 3. *** FIX: Point to your specific folder and file ***
        // Folder: admin/dahboard
        // File:   index.blade.php
        return view('admin.dahboard.index', [
            'totalUsers' => $totalUsers,
            'totalRequests' => $totalRequests,
            'totalComplaints' => $totalComplaints,
            'totalCompleted' => $totalCompleted,
            'recentActivity' => $recentActivity
        ]);
    }
}
