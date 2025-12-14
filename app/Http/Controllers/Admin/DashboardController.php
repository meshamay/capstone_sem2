<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\DocumentRequest;
use App\Models\Complaint;
use App\Models\BarangayOfficial; 

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('check.admin');
    }

    public function index()
    {
        $totalDocumentRequests = DocumentRequest::count();
        $totalComplaints = Complaint::count();
        
        $stats = [
            'totalUsers'      => User::where('role', 'resident')->count(), // Total registered residents
            'totalRequests'   => $totalDocumentRequests,
            'totalComplaints' => $totalComplaints,
            
            'completed'       => DocumentRequest::where('status', 'completed')->count() 
                               + Complaint::where('status', 'completed')->count(),
        ];

        $documents = DocumentRequest::with('resident:id,first_name,last_name,resident_id')
            ->latest('created_at')
            ->take(10)
            ->get();

        $complaints = Complaint::with('user:id,first_name,last_name,resident_id')
            ->latest('created_at')
            ->take(10)
            ->get();

        $transactions = $documents->concat($complaints)->sortByDesc('created_at')->take(15);
        
        return view('admin.dashboard.index', compact(
            'stats', 
            'transactions'
        ));
    }
}