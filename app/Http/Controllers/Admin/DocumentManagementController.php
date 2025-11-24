<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); 
        $this->middleware('check.admin'); 
    }

    /**
     * Display the blade view for the Documents page.
     */
    public function showDocumentsPage()
    {
        // We will create this file later. For now, it prevents a 404 error.
        // Make sure you create the 'documents' folder inside 'resources/views/admin/'
        if (!view()->exists('admin.documents.index')) {
            return "<h1>Document Page (admin.documents.index) - View file not created yet.</h1>";
        }
        return view('admin.documents.index'); 
    }

    /**
     * Display a listing of all document requests for the admin table (API).
     */
    public function index(Request $request)
    {
        // Fetch all requests, eager-load the resident who made the request
        $requests = DocumentRequest::with('resident:id,resident_id,first_name,last_name,contact_number')
                                    ->latest()
                                    ->paginate(10);

        return response()->json([
            'requests' => $requests->items(),
            'pagination' => [
                'total' => $requests->total(),
                'per_page' => $requests->perPage(),
                'current_page' => $requests->currentPage(),
                'last_page' => $requests->lastPage(),
            ],
        ]);
    }

    /**
     * Updates the status of a specific document request (API).
     */
    public function updateStatus(Request $request, DocumentRequest $documentRequest)
    {
        // 1. Validation: Ensure the new status is valid
        $request->validate([
            'status' => 'required|in:pending,in progress,completed',
        ]);

        // 2. Update the status and set the processor ID
        $documentRequest->status = $request->status;
        
        if ($request->status !== 'pending') {
            $documentRequest->processed_by = Auth::id(); // Set the current admin user ID
        } else {
            $documentRequest->processed_by = null; 
        }

        $documentRequest->save();

        // 3. Return the updated request
        return response()->json([
            'message' => "Request #{$documentRequest->id} status updated to '{$documentRequest->status}'.",
            'request' => $documentRequest->load('resident')
        ]);
    }
}