<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DocumentRequest;
use App\Models\Complaint;
use App\Models\BarangayOfficial; // Assuming you might use this later

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('check.admin');
    }

    public function index()
    {
        // Define status constants used in the database (Must be capitalized)
        $statusCompleted = 'Completed';
        
        // 1. Calculate Statistics for the Cards
        $totalDocumentRequests = DocumentRequest::count();
        $totalComplaints = Complaint::count();
        
        $stats = [
            // Total Counts
            'totalUsers'      => User::where('role', 'resident')->count(), // Total registered residents
            'totalRequests'   => $totalDocumentRequests,
            'totalComplaints' => $totalComplaints,
            
            // FIX: Calculate total completed across BOTH models (Document + Complaint)
            'completed'       => DocumentRequest::where('status', $statusCompleted)->count() 
                               + Complaint::where('status', $statusCompleted)->count(),
        ];

        // 2. Fetch Latest Document Requests
        $documents = DocumentRequest::with('resident:id,first_name,last_name,resident_id')
            ->latest('created_at')
            ->take(10)
            ->get();

        // 3. Fetch Latest Complaints
        $complaints = Complaint::with('user:id,first_name,last_name,resident_id')
            ->latest('created_at')
            ->take(10)
            ->get();

        // 4. Merge and Sort (Consolidate activity into one feed, max 15)
        $transactions = $documents->concat($complaints)->sortByDesc('created_at')->take(15);
        
        // 🚀 FIX: Correct View Path to 'admin.dashboard.index'
        return view('admin.dashboard.index', compact(
            'stats', 
            'transactions'
        ));
    }
}