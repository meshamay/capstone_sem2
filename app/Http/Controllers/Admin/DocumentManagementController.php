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
        // Ensure only logged-in Admins can access this
        $this->middleware('auth'); 
        $this->middleware('check.admin'); 
    }

    /**
     * Display the Documents page with the table of requests.
     */
    public function showDocumentsPage(Request $request)
    {
        // 1. Start the query to fetch document requests
        // Eager load 'resident' to get their name (first_name, last_name)
        $query = DocumentRequest::with('resident');

        // 2. Search Logic (Optional: if you have a search bar)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('resident', function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('resident_id', 'like', "%{$search}%");
            });
        }

        // 3. Filter by Status (Optional)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 4. Fetch data (10 per page)
        $requests = $query->latest()->paginate(10)->withQueryString();

        // 5. Calculate Stats for the top cards (Pending, Processing, Completed)
        $pendingCount    = DocumentRequest::where('status', 'pending')->count();
        $processingCount = DocumentRequest::where('status', 'in progress')->count();
        $completedCount  = DocumentRequest::where('status', 'completed')->count();

        // 6. Return the view with all data
        // Make sure you have the file: resources/views/admin/documents/index.blade.php
        return view('admin.documents.index', compact(
            'requests', 
            'pendingCount', 
            'processingCount', 
            'completedCount'
        ));
    }

    /**
     * Updates the status of a specific document request.
     * Route: PUT /admin/documents/{id}/update
     */
    public function updateStatus(Request $request, $id)
    {
        $documentRequest = DocumentRequest::findOrFail($id);

        // Validation
        $request->validate([
            'status' => 'required|in:pending,in progress,completed,rejected',
        ]);

        // Update status
        $documentRequest->status = $request->status;
        
        // Track who processed it
        if ($request->status !== 'pending') {
            $documentRequest->processed_by = Auth::id(); 
        }

        $documentRequest->save();

        return back()->with('success', "Request #{$documentRequest->id} updated to '{$request->status}'.");
    }
}