<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    /**
     * Display a listing of all complaints for admins.
     *
     * @return \Illuminate\View\View
     */
// app/Http/Controllers/Admin/ComplaintController.php

public function index(Request $request)
{
    // 1. Start the query builder
    $query = Complaint::with('user');
    
    // --- Apply Filters (if any are present in the request) ---
    if ($request->filled('search')) {
        $query->where('transaction_no', 'like', '%' . $request->input('search') . '%');
    }
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }
    
    // 🛑 CRITICAL LINE: Use paginate() to create the Paginator object
    $complaints = $query->latest()->paginate(10)->withQueryString();

    // 2. Calculate stats (using the base Model/Query for accurate totals)
    $stats = [
        'total'       => Complaint::count(),
        'pending'     => Complaint::where('status', 'Pending')->count(),
        'in_progress' => Complaint::where('status', 'In Progress')->count(),
        'completed'   => Complaint::where('status', 'Completed')->count(),
    ];

    return view('admin.complaints.index', compact('complaints', 'stats'));
}

    /**
     * Display the specified complaint.
     *
     * @param  \App\Models\Complaint  $complaint
     * @return \Illuminate\View\View
     */
    public function show(Complaint $complaint)
    {
        // Eager load the user relationship to display complainant details
        $complaint->load('user');

        return view('admin.complaints.show', compact('complaint'));
    }

    /**
     * Update the status of the specified complaint.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Complaint  $complaint
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, Complaint $complaint)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:Pending,In Progress,Completed',
        ]);

        $complaint->status = $validated['status'];

        // Set completion date if status is 'Completed', otherwise nullify it.
        if ($validated['status'] === 'Completed') {
            $complaint->date_completed = now();
        } else {
            $complaint->date_completed = null;
        }

        $complaint->save();

        return redirect()->route('admin.complaints.show', $complaint)->with('success', 'Complaint status has been updated successfully!');
    }
}