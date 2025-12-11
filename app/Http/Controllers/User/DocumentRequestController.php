<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Needed for transactions
use Illuminate\Support\Str;
use App\Models\DocumentRequest;

class DocumentRequestController extends Controller
{
    /**
     * Display the list of document requests.
     */
    public function index()
    {
        $user = Auth::user();

        // Fetch requests for the logged-in user with relationships
        $myRequests = DocumentRequest::where('resident_id', $user->id)
            ->with(['certificateData', 'clearanceData', 'indigencyData', 'residencyData']) // Eager load details
            ->latest()
            ->get();

        // Calculate stats
        $stats = [
            'pending'    => $myRequests->where('status', 'pending')->count(),
            'processing' => $myRequests->where('status', 'in progress')->count(),
            'completed'  => $myRequests->where('status', 'completed')->count(),
        ];

        // Ensure this view name matches your folder structure
        return view('user.document-requests.index', compact('myRequests', 'stats', 'user'));
    }

    /**
     * Handle submission (AJAX).
     */
    public function store(Request $request)
    {
        // 1. Common Validation
        $request->validate([
            'document_type' => 'required|string',
        ]);

        DB::beginTransaction(); // Start Database Transaction

        try {
            // 2. Generate Tracking Number
            $trackingNumber = 'DOC-' . strtoupper(Str::random(8));

            // 3. Create the Parent Entry (Common for all)
            $docRequest = DocumentRequest::create([
                'resident_id'     => Auth::id(),
                'tracking_number' => $trackingNumber,
                'document_type'   => $request->document_type,
                'purpose'         => $request->purpose ?? 'Request for ' . $request->document_type, // Fallback purpose
                'status'          => 'pending',
                'date_requested'  => now(),
            ]);

            // 4. Switch Logic to save to the specific Child Table
            switch ($request->document_type) {
                
                // Case 1: Barangay Certificate
                case 'Barangay Certificate':
                    $validated = $request->validate([
                        'purpose'   => 'required|string|max:255',
                        'cedula_no' => 'nullable|string|max:255',
                        'is_voter'  => 'nullable|string',
                    ]);
                    // Save to cert_certificate_details table
                    $docRequest->certificateData()->create($validated);
                    break;

                // Case 2: Barangay Clearance
                case 'Barangay Clearance':
                    $validated = $request->validate([
                        'purpose'   => 'required|string|max:255',
                        'cedula_no' => 'nullable|string|max:255',
                        'is_voter'  => 'nullable|string',
                    ]);
                    // Save to cert_clearance_details table
                    $docRequest->clearanceData()->create($validated);
                    break;

                // Case 3: Certificate of Indigency
                case 'Certificate of Indigency':
                    $validated = $request->validate([
                        'purpose'        => 'required|string',
                        'resident_years' => 'required|string',
                        'proof_file'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                    ]);

                    // Handle File Upload if exists
                    if ($request->hasFile('proof_file')) {
                        $path = $request->file('proof_file')->store('documents', 'public');
                        // Append file path to purpose since we didn't make a file column in migration
                        $validated['purpose'] .= " (File: " . $path . ")";
                    }
                    
                    // Remove proof_file from array before saving (as column doesn't exist)
                    unset($validated['proof_file']);

                    // Save to cert_indigency_details table
                    $docRequest->indigencyData()->create($validated);
                    break;

                // Case 4: Certificate of Residency
                case 'Certificate of Residency':
                    $validated = $request->validate([
                        'civil_status' => 'required|string',
                        'citizenship'  => 'required|string',
                        'purpose'      => 'required|string' // We added this input in the Blade
                    ]);
                    // Save to cert_residency_details table
                    $docRequest->residencyData()->create($validated);
                    break;
            }

            DB::commit(); // Save everything to database

            // Return JSON for the AJAX Frontend
            return response()->json([
                'message' => 'Request submitted successfully!',
                'tracking_number' => $trackingNumber
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack(); // Undo changes if error
            
            // Return Error JSON
            return response()->json([
                'message' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display a single request (Optional).
     */
    public function show(DocumentRequest $documentRequest)
    {
        if ($documentRequest->resident_id !== Auth::id()) {
            abort(403);
        }
        return view('user.document-requests.show', compact('documentRequest'));
    }
}