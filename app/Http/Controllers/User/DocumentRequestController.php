<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\DocumentRequest;
use App\Models\User;
use App\Models\AuditLog;
use App\Notifications\DocumentRequestSubmitted;
use App\Notifications\DocumentRequestSubmittedAdmin;
use Illuminate\Support\Facades\Log; // Added for diagnostics

class DocumentRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     * 🚀 FIX: This method must be named 'index' to match the route.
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

        // 🚀 ALIGNMENT FIX: Status checks should be lowercase for consistency with DB constraint
        $stats = [
            'pending'    => $myRequests->where('status', 'pending')->count(),
            'processing' => $myRequests->where('status', 'in progress')->count(),
            'completed'  => $myRequests->where('status', 'completed')->count(),
        ];

        return view('user.document-requests.index', compact('myRequests', 'stats'));
    }

    /**
     * Handle document request submission.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // 1. Common Validation
        $request->validate([
            'document_type'         => 'required|string',
            'length_of_residency'   => 'required|string|max:100', 
            'valid_id_number'       => 'required|string|max:50',  
            'registered_voter'      => 'required|string|in:Yes,No', 
        ]);

        DB::beginTransaction();

        try {
            // 2. Generate Tracking Number
            $trackingNumber = 'DOC-' . strtoupper(Str::random(8));

            // 3. Create the Parent Entry
            $docRequestData = [
                'resident_id'           => Auth::id(),
                'tracking_number'       => $trackingNumber,
                'document_type'         => $request->document_type,
                'purpose'               => $request->purpose ?? 'Request for ' . $request->document_type,
                'status'                => 'pending', // 🚀 CRITICAL FIX: Changed to lowercase 'pending'
                'date_requested'        => now(),
                'length_of_residency'   => $request->input('length_of_residency'), 
                'valid_id_number'       => $request->input('valid_id_number'),
                'registered_voter'      => $request->input('registered_voter'),
            ];

            $docRequest = DocumentRequest::create($docRequestData);

            // Log audit
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'Document Request Submitted',
                'description' => $request->document_type,
            ]);

            // 4. Switch Logic to save to the specific Child Table
            switch ($request->document_type) {
                
                case 'Barangay Certificate':
                case 'Barangay Clearance':
                    $validated = $request->validate([
                        'purpose'   => 'required|string|max:255',
                        'cedula_no' => 'nullable|string|max:255', 
                        'is_voter'  => 'nullable|string',
                    ]);
                    
                    $relationship = ($request->document_type === 'Barangay Certificate') 
                        ? 'certificateData' : 'clearanceData';
                        
                    unset($validated['is_voter']); 
                    
                    $docRequest->{$relationship}()->create($validated);
                    break;

                case 'Certificate of Indigency':
                    $validated = $request->validate([
                        'purpose'           => 'required|string',
                        'resident_years'    => 'required|string', 
                        'proof_file'        => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                    ]);
                    
                    if ($request->hasFile('proof_file')) {
                        $request->file('proof_file')->store('documents', 'public');
                    }
                    
                    unset($validated['proof_file']);
                    
                    $docRequest->indigencyData()->create($validated);
                    break;

                case 'Certificate of Residency':
                    $validated = $request->validate([
                        'civil_status'      => 'required|string',
                        'citizenship'       => 'required|string',
                        'purpose'           => 'required|string',
                        'resident_years'    => 'required|string', 
                    ]);
                    
                    $docRequest->residencyData()->create($validated);
                    break;
            }
            
            // 5. DISPATCH THE NOTIFICATION
            $user = Auth::user();
            if ($user) {
                $user->notify(new DocumentRequestSubmitted($docRequest));
            }

            // Notify admins
            $admins = User::whereIn('role', ['admin', 'super admin', 'super_admin'])
                          ->orWhereIn('user_type', ['admin', 'super admin', 'super_admin'])
                          ->get();
            foreach ($admins as $admin) {
                $admin->notify(new DocumentRequestSubmittedAdmin($docRequest));
            }

            DB::commit();

            return response()->json([
                'message' => 'Request submitted successfully! A notification has been sent.',
                'tracking_number' => $trackingNumber
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // 🛑 CRITICAL DIAGNOSTIC STEP: LOG THE ACTUAL ERROR
            // This is kept here just in case a new error (e.g., child table) emerges.
            Log::error('DOCUMENT SUBMISSION FAILED: ' . $e->getMessage(), ['exception' => $e]);
            
            // Return the specific error message in the JSON response
            $message = property_exists($e, 'validator') ? $e->validator->errors()->all() : $e->getMessage();
            
            return response()->json([
                'message' => 'Server Error: ' . $message,
                'type' => 'diagnostic'
            ], 500);
        }
    }
}