<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Models\Notification;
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
        // --- UPDATED HERE: Eager load specific document details ---
        // We load 'resident' (the user) AND the specific child tables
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

        $request->validate([
            'status' => 'required|in:pending,in progress,completed,rejected',
        ]);

        $documentRequest->status = $request->status;

        if ($request->status !== 'pending') {
            $documentRequest->processed_by = Auth::id();
        }

        $documentRequest->save();

        // Create Notification for the user
        Notification::create([
            'user_id' => $documentRequest->resident_id,
            'message' => 'Your document request for a ' . $documentRequest->document_type . ' has been updated to ' . $documentRequest->status . '.',
            'link' => route('user.document-requests.index'), // Adjust route name if needed
        ]);

        return back()->with('success', "Request updated to '{$request->status}' successfully.");
    }

    // Fetch single document request for modal (if used via AJAX)
    public function getDocumentRequest($id)
    {
        // --- UPDATED HERE: Also load specific details for AJAX requests ---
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