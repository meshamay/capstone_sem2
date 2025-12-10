<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Show the Registration View.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle the AJAX Registration Request (All steps in one).
     * Renamed from 'registerUser' to 'register' to match your route.
     */
    public function register(Request $request)
    {
        // 1. Validate All Inputs
        $validator = Validator::make($request->all(), [
            // Step 1 Fields
            'first_name'     => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'middle_name'    => 'nullable|string|max:255',
            'suffix'         => 'nullable|string|max:50',
            'gender'         => 'required|string',
            'age'            => 'required|integer|min:18',
            'civil_status'   => 'required|string',
            'dob'            => 'required|date',
            'place_of_birth' => 'required|string',
            'photo'          => 'required|image|max:5120', // 5MB Limit

            // Step 2 Fields
            'contact_number' => 'required|string|max:15',
            'email'          => 'nullable|email|unique:users,email',
            'address'        => 'required|string|max:255',
            'username'       => 'required|string|unique:users,username',
            'password'       => ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            'id_front'       => 'required|image|max:5120',
            'id_back'        => 'required|image|max:5120',
            'agree'          => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors'  => $validator->errors()
            ], 422);
        }

        try {
            // 2. Handle File Uploads
            // We store them in 'uploads/...' inside the public disk
            $photoPath   = $request->file('photo')->store('uploads/profile_photos', 'public');
            $idFrontPath = $request->file('id_front')->store('uploads/ids', 'public');
            $idBackPath  = $request->file('id_back')->store('uploads/ids', 'public');

            // 3. Generate Custom Resident ID
            $latestUser = User::latest('id')->first();
            $nextId = $latestUser ? $latestUser->id + 1 : 1;
            $residentId = 'RS-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);

            // 4. Create User in Database
            $user = User::create([
                'resident_id'    => $residentId,
                'first_name'     => $request->first_name,
                'last_name'      => $request->last_name,
                'middle_name'    => $request->middle_name,
                'suffix'         => $request->suffix,
                'gender'         => $request->gender,
                'age'            => $request->age,
                'civil_status'   => $request->civil_status,
                'birthdate'      => $request->dob,
                'citizenship'    => $request->citizenship,
                'place_of_birth' => $request->place_of_birth,
                'contact_number' => $request->contact_number,
                'email'          => $request->email,
                'address'        => $request->address,
                'username'       => $request->username,
                'password'       => Hash::make($request->password),

                // File Paths
                'photo_path'     => $photoPath,
                'id_front_path'  => $idFrontPath,
                'id_back_path'   => $idBackPath,

                'role'           => 'resident',
                // FIX: Status must be lowercase 'pending' to satisfy Database Check Constraint
                'status'         => 'pending',
            ]);

            // 5. Send Notification (Optional - Wrapped in try/catch so it doesn't fail registration)
            try {
                // Mail::raw(...) code here if needed
            } catch (\Exception $e) {
                // Log error
            }

            // 6. Return Success
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }
}