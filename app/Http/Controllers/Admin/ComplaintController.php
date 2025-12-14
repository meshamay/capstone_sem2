<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\AuditLog;
use App\Notifications\ComplaintStatusUpdated; // 🚀 ADDED: Notification Class
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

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
            $search = $request->search;
            // Search by transaction_no directly OR search user names/IDs (more robust)
            $query->where('transaction_no', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('resident_id', 'like', "%{$search}%");
                  });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $complaints = $query->latest()->paginate(10)->withQueryString();

        // Ensure status strings match database values (e.g., 'Pending', not 'pending')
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

        if ($validated['status'] === 'completed') {
            $complaint->date_completed = Carbon::now();
        } else {
            $complaint->date_completed = null;
        }

        $complaint->save();

        // Log audit
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'Complaint Status Updated',
            'description' => "Updated to '{$validated['status']}' for tracking number {$complaint->transaction_no}",
        ]);

        // 🚀 NOTIFICATION FIX: Send Status Update Notification
        $user = $complaint->user; 
        if ($user) {
            $user->notify(new ComplaintStatusUpdated($complaint));
        }

        return redirect()->route('admin.complaints.index')
            ->with('success', "Complaint {$complaint->transaction_no} updated to {$complaint->status}.");
    }
}