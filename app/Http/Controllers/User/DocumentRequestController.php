<?php

namespace App\Http\Controllers\User;

// app/Http/Controllers/User/DocumentRequestController.php

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\DocumentRequest;

class DocumentRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $residentId = Auth::id();

        // Fetch all requests for the current user, ordered by the most recent
        $myRequests = DocumentRequest::where('resident_id', $residentId)
                                     ->latest()
                                     ->get();

        // Calculate stats from the fetched collection
        $stats = [
            'pending'    => $myRequests->where('status', 'pending')->count(),
            'processing' => $myRequests->where('status', 'in progress')->count(),
            'completed'  => $myRequests->where('status', 'completed')->count(),
        ];

        // Correct the view path to use a hyphen and pass the required data
        return view('user.document-requests.index', compact('myRequests', 'stats'));
    }

    /**
     * Handle submission (AJAX).
     */
    public function store(Request $request)
    {
        // 1. Common Validation - **CRITICAL UPDATE**
        // These rules apply to the fields we added to the parent DocumentRequest table.
        $request->validate([
            'document_type' => 'required|string',
            
            // Existing field (now marked required based on forms)
            'length_of_residency' => 'required|string|max:100', 
            
            // 🚀 NEW FIX: VALID ID NUMBER
            'valid_id_number' => 'required|string|max:50',  
            
            // 🚀 NEW FIX: REGISTERED VOTER
            'registered_voter' => 'required|string|in:Yes,No', 
        ]);

        DB::beginTransaction();

        try {
            // 2. Generate Tracking Number
            $trackingNumber = 'DOC-' . strtoupper(Str::random(8));

            // 3. Create the Parent Entry (Common for all)
            // 🚨 FIX: Capture all common input fields for the parent record.
            $docRequestData = [
                'resident_id'         => Auth::id(),
                'tracking_number'     => $trackingNumber,
                'document_type'       => $request->document_type,
                'purpose'             => $request->purpose ?? 'Request for ' . $request->document_type,
                'status'              => 'pending',
                'date_requested'      => now(),
                
                // 🚀 NEW: Fields saved to the parent table for easy admin access
                'length_of_residency' => $request->input('length_of_residency'), 
                'valid_id_number'     => $request->input('valid_id_number'),
                'registered_voter'    => $request->input('registered_voter'),
            ];

            $docRequest = DocumentRequest::create($docRequestData);

            // 4. Switch Logic to save to the specific Child Table
            // NOTE: The child table creation logic below should use specific fields 
            // if needed, but we rely on the parent table for common fields now.
            switch ($request->document_type) {
                
                // Case 1 & 2: Barangay Certificate / Clearance
                case 'Barangay Certificate':
                case 'Barangay Clearance':
                    // These cases still rely on the original form fields which may overlap
                    $validated = $request->validate([
                        'purpose'   => 'required|string|max:255',
                        // Note: If you still need to save 'cedula_no' or 'is_voter' 
                        // to the child tables, their validation and saving logic should be here.
                        'cedula_no' => 'nullable|string|max:255', 
                        'is_voter'  => 'nullable|string',
                    ]);
                    
                    $relationship = ($request->document_type === 'Barangay Certificate') 
                        ? 'certificateData' : 'clearanceData';
                        
                    // Remove fields already saved to parent table if they conflict
                    unset($validated['is_voter']); 
                    
                    $docRequest->{$relationship}()->create($validated);
                    break;

                // Case 3: Certificate of Indigency
                case 'Certificate of Indigency':
                    $validated = $request->validate([
                        'purpose'          => 'required|string',
                        'resident_years'   => 'required|string', // Field specific to this modal/child table
                        'proof_file'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                    ]);
                    
                    if ($request->hasFile('proof_file')) {
                        $path = $request->file('proof_file')->store('documents', 'public');
                        // Logic to save $path
                    }
                    
                    unset($validated['proof_file']);
                    
                    $docRequest->indigencyData()->create($validated);
                    break;

                // Case 4: Certificate of Residency
                case 'Certificate of Residency':
                    $validated = $request->validate([
                        'civil_status'     => 'required|string',
                        'citizenship'      => 'required|string',
                        'purpose'          => 'required|string',
                        'resident_years'   => 'required|string', // Field specific to this modal/child table
                    ]);
                    
                    $docRequest->residencyData()->create($validated);
                    break;
            }

            DB::commit();

            return response()->json([
                'message' => 'Request submitted successfully!',
                'tracking_number' => $trackingNumber
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Return Error JSON
            $message = property_exists($e, 'validator') ? $e->validator->errors()->all() : $e->getMessage();
            
            return response()->json([
                'message' => 'Server Error: ' . $message
            ], 500);
        }
    }

    // ... show method remains the same ...
}