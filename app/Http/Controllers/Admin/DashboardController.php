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
        $totalUsers = User::where('user_type', 'resident')->count();
        $totalRequests = DocumentRequest::count();
        $totalComplaints = 0; // Update if you track complaints separately

        $stats = [
            'pending' => DocumentRequest::where('status', 'pending')->count(),
            'processing' => DocumentRequest::where('status', 'in progress')->count(),
            'completed' => DocumentRequest::where('status', 'completed')->count()
        ];

        $myRequests = DocumentRequest::with('resident:id,first_name,last_name')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.dashboard.index', compact(
            'totalUsers',
            'totalRequests',
            'totalComplaints',
            'stats',
            'myRequests'
        ));
    }
}
