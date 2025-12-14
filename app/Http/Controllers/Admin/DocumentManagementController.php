<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Models\User; // Ensure User model is imported for notify()
use App\Models\AuditLog;
use App\Notifications\DocumentRequestStatusUpdated; // 🚀 ADDED: Notification Class
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); 
        $this->middleware('check.admin'); 
    }

    // Show Documents Page
    public function showDocumentsPage(Request $request)
    {
        // --- Eager load specific document details ---
        $query = DocumentRequest::with([
            'resident', 
            'certificateData', 
            'clearanceData', 
            'indigencyData', 
            'residencyData'
        ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('resident', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('resident_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $documentRequests = $query->latest()->paginate(10)->withQueryString();

        // 🚀 FIX: Updated status checks to use database capitalization
        $totalRequests   = DocumentRequest::count();
        $pendingCount    = DocumentRequest::where('status', 'pending')->count();
        $processingCount = DocumentRequest::where('status', 'in progress')->count();
        $completedCount  = DocumentRequest::where('status', 'completed')->count();

        return view('admin.documents.index', compact(
            'documentRequests',
            'totalRequests',
            'pendingCount', 
            'processingCount', 
            'completedCount'
        ));
    }

    // Update Status
    public function updateStatus(Request $request, $id)
    {
        $documentRequest = DocumentRequest::findOrFail($id);

        // 🚀 NOTE: Validation needs to match database capitalization for consistency
        $request->validate([
            'status' => 'required|in:pending,in progress,completed,rejected',
        ]);

        $documentRequest->status = $request->status;

        if ($request->status !== 'pending') {
            $documentRequest->processed_by = Auth::id();
        }
        
        // Add date_completed if status is completed
        if ($documentRequest->status === 'completed') {
            $documentRequest->date_completed = now();
        }

        $documentRequest->save();

        // Log audit
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'Document Request Status Updated',
            'description' => "Updated to '{$request->status}' for tracking number {$documentRequest->tracking_number}",
        ]);

        // 🛑 CRITICAL FIX: Use the Laravel Notification system
        $user = $documentRequest->resident; 
        
        if ($user) {
            $user->notify(new DocumentRequestStatusUpdated($documentRequest));
        }

        return back()->with('success', "Request updated to '{$request->status}' successfully.");
    }

    // Fetch single document request for modal (if used via AJAX)
    public function getDocumentRequest($id)
    {
        // --- Eager load specific details for AJAX requests ---
        $documentRequest = DocumentRequest::with([
            'resident',
            'certificateData', 
            'clearanceData', 
            'indigencyData', 
            'residencyData'
        ])->findOrFail($id);

        return response()->json([
            'request' => $documentRequest,
            'resident' => $documentRequest->resident,
            // Include specific data in the JSON response
            'details' => [
                'certificate' => $documentRequest->certificateData,
                'clearance'   => $documentRequest->clearanceData,
                'indigency'   => $documentRequest->indigencyData,
                'residency'   => $documentRequest->residencyData,
            ]
        ]);
    }
}