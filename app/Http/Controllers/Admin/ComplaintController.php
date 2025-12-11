<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ComplaintController extends Controller
{
    /**
     * Display the list of complaints (Index).
     */
public function index(Request $request)
    {
        // 🚀 CRITICAL: We MUST eager load 'user' here so the modals have data
        $query = Complaint::with('user'); 
        
        if ($request->filled('search')) {
            $query->where('transaction_no', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $complaints = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total'       => Complaint::count(),
            'pending'     => Complaint::where('status', 'Pending')->count(),
            'in_progress' => Complaint::where('status', 'In Progress')->count(),
            'completed'   => Complaint::where('status', 'Completed')->count(),
        ];

        return view('admin.complaints.index', compact('complaints', 'stats'));
    }

    /**
     * Display the specific complaint details (Show).
     */
    public function show(Complaint $complaint)
    {
        // 🚀 CRITICAL: Load the user data so we can display Registration Info
        $complaint->load('user');

        return view('admin.complaints.show', compact('complaint'));
    }

    /**
     * Update the complaint status (Update).
     */
    public function update(Request $request, Complaint $complaint)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed',
        ]);

        $complaint->status = $validated['status'];

        if ($validated['status'] === 'Completed') {
            $complaint->date_completed = Carbon::now();
        } else {
            $complaint->date_completed = null;
        }

        $complaint->save();

        return redirect()->route('admin.complaints.index')
            ->with('success', "Complaint {$complaint->transaction_no} updated to {$complaint->status}.");
    }
}