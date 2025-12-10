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
        $query = DocumentRequest::with('resident');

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

        Notification::create([
            'user_id' => $documentRequest->resident_id,
            'message' => 'Your document request for a ' . $documentRequest->document_type . ' has been updated to ' . $documentRequest->status . '.',
            'link' => route('user.document-requests.index'),
        ]);

        return back()->with('success', "Request updated to '{$request->status}' successfully.");
    }

    // Fetch single document request for modal
    public function getDocumentRequest($id)
    {
        $documentRequest = DocumentRequest::with('resident')->findOrFail($id);

        return response()->json([
            'request' => $documentRequest,
            'resident' => $documentRequest->resident,
        ]);
    }
}
