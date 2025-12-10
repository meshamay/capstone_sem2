<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DocumentRequest;
use App\Notifications\DocumentRequested; // Ensure this exists or remove the notify line
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage; // Added for file handling

class DocumentRequestController extends Controller
{
    /**
     * Display the list of document requests for the logged-in user.
     */
    public function index()
    {
        $user = Auth::user();

        // Fetch requests belonging ONLY to the logged-in user
        $myRequests = DocumentRequest::where('resident_id', $user->id)
            ->with('processedBy') // Eager load the admin info
            ->latest()
            ->get();

        // Calculate stats for the user dashboard cards
        $stats = [
            'pending'    => $myRequests->where('status', 'pending')->count(),
            'processing' => $myRequests->where('status', 'in progress')->count(),
            'completed'  => $myRequests->where('status', 'completed')->count(),
        ];

        return view('user.document-requests.index', compact('myRequests', 'stats', 'user'));
    }

    /**
     * Handle submission of a new document request.
     */
    public function store(Request $request)
    {
        // 1. Validate form input
        $request->validate([
            'document_type'      => 'required|string|max:255',
            'purpose'            => 'required|string|max:500',
            // Optional fields from the Modals
            'residency_years'    => 'nullable|string',
            'id_number'          => 'nullable|string',
            'is_voter'           => 'nullable|string',
            'indigency_category' => 'nullable|string',
            'other_purpose'      => 'nullable|string',
            'proof_file'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048', // Max 2MB
        ]);

        // 2. Generate a unique tracking number
        $trackingNumber = 'DOC-' . strtoupper(Str::random(8));

        // 3. Combine extra details into the "Purpose" field
        // This allows us to save all the modal data without changing the database columns.
        $combinedPurpose = $request->purpose;

        if ($request->filled('indigency_category')) {
            $combinedPurpose = "Category: " . $request->indigency_category . " | " . $combinedPurpose;
        }

        if ($request->filled('other_purpose')) {
             $combinedPurpose .= " (Other: " . $request->other_purpose . ")";
        }

        // Add Residency Info
        $details = [];
        if ($request->filled('residency_years')) {
            $details[] = "Residency: " . $request->residency_years;
        }
        if ($request->filled('is_voter')) {
            $details[] = "Voter: " . $request->is_voter;
        }
        if ($request->filled('id_number')) {
            $details[] = "ID: " . $request->id_number;
        }

        // 4. Handle File Upload (For Indigency)
        if ($request->hasFile('proof_file')) {
            // Save file to 'storage/app/public/documents'
            $path = $request->file('proof_file')->store('documents', 'public');
            $details[] = "File: " . $path; 
        }

        // Append details to purpose string
        if (!empty($details)) {
            $combinedPurpose .= " | " . implode(' | ', $details);
        }

        // 5. Create the document request
        $documentRequest = DocumentRequest::create([
            'resident_id'     => Auth::id(),
            'tracking_number' => $trackingNumber,
            'document_type'   => $request->document_type,
            'purpose'         => $combinedPurpose, // Saves the combined text
            'status'          => 'pending',
            'date_requested'  => now(),
        ]);

        // 6. Notify the user (Optional - comment out if you don't have the Notification class)
        // if (class_exists(DocumentRequested::class)) {
        //     Auth::user()->notify(new DocumentRequested($trackingNumber, $request->document_type));
        // }

        return back()->with([
            'success'    => 'Request submitted successfully!',
            'success_id' => $trackingNumber,
        ]);
    }

    /**
     * Display a single document request details.
     */
    public function show(DocumentRequest $documentRequest)
    {
        // Ensure the logged-in user owns this request
        if ($documentRequest->resident_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('user.document-requests.show', compact('documentRequest'));
    }
}