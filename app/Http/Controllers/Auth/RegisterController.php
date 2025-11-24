<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    /**
     * Show the application registration form.
     */
    public function showRegistrationForm(Request $request)
    {
        $step = $request->session()->has('registration_data') ? 2 : 1;
        return view('auth.register', compact('step'));
    }

    /**
     * Handle submission of Step 1 (Personal Information).
     */
    public function processStep1(Request $request)
    {
        // 1. Validation Logic for Step 1
        $validatedStep1 = $request->validate([
            'last_name' => ['required', 'string', 'max:255'],
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'suffix' => ['nullable', 'string', 'max:255'],
            'gender' => ['required', 'string', 'in:Male,Female,Non Binary,Prefer not to say'],
            'age' => ['required', 'integer', 'min:1'], 
            'civil_status' => ['required', 'string', 'in:Single,Married,Widowed,Divorced'],
            'birthdate' => ['required', 'date'], 
            'citizenship' => ['nullable', 'string', 'max:255'],
            'place_of_birth' => ['required', 'string', 'max:255'],
            'photo' => ['required', 'image', 'mimes:jpeg,png', 'max:5120'],
        ]);

        // 2. Handle Photo Upload
        $photoPath = $request->file('photo')->store('uploads/proofs', 'public');
        $validatedStep1['photo_path'] = $photoPath; 

        unset($validatedStep1['photo']); // Prevents UploadedFile serialization error

        // 3. Store Step 1 data in the session
        $request->session()->put('registration_data', $validatedStep1);
        
        return redirect()->route('register');
    }

    /**
     * Handle the request to go back to Step 1 and clear session data.
     */
    public function backToStep1(Request $request)
    {
        $registrationData = $request->session()->get('registration_data', []);

        if (isset($registrationData['photo_path'])) {
            Storage::disk('public')->delete($registrationData['photo_path']);
        }

        $request->session()->forget('registration_data');
        
        return redirect()->route('register');
    }

    /**
     * Handle final registration request (Step 2 submission).
     */
    public function register(Request $request)
    {
        if (!$request->session()->has('registration_data')) {
            return redirect()->route('register')->withErrors(['session_error' => 'Please complete Step 1 first.']);
        }

        // 1. Validation Logic for Step 2
        $validatedStep2 = $request->validate([
            'contact_number' => ['required', 'string', 'max:10', 'unique:users,contact_number'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users,email'],
            'address' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'password' => [
                'required', 
                'string', 
                'confirmed', 
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
            'agree' => ['required', 'accepted'],
            'id_front' => ['required', 'image', 'mimes:jpeg,png', 'max:5120'],
            'id_back' => ['required', 'image', 'mimes:jpeg,png', 'max:5120'],
        ]);

        // 2. Handle ID Uploads
        $paths = [
            'id_front_path' => $request->file('id_front')->store('uploads/proofs', 'public'),
            'id_back_path' => $request->file('id_back')->store('uploads/proofs', 'public'),
        ];
        
        // 3. Merge Step 1 (from session) and Step 2 data
        $step1Data = $request->session()->get('registration_data');
        $allData = array_merge($step1Data, $validatedStep2, $paths);

        // 4. Create the User Record
        User::create([
            'last_name' => $allData['last_name'],
            'first_name' => $allData['first_name'],
            'middle_name' => $allData['middle_name'] ?? null,
            'suffix' => $allData['suffix'] ?? null,
            'gender' => $allData['gender'],
            'age' => $allData['age'],
            'civil_status' => $allData['civil_status'],
            'birthdate' => $allData['birthdate'], 
            'citizenship' => $allData['citizenship'] ?? null,
            'place_of_birth' => $allData['place_of_birth'],
            
            'contact_number' => $allData['contact_number'],
            'email' => $allData['email'] ?? null,
            'address' => $allData['address'],
            'username' => $allData['username'],
            'password' => Hash::make($allData['password']),
            
            'photo_path' => $allData['photo_path'],
            'id_front_path' => $allData['id_front_path'],
            'id_back_path' => $allData['id_back_path'],

            'status' => 'pending', 
            'user_type' => 'resident', 
        ]);

        // 5. Clean up session data and redirect to login
        $request->session()->forget('registration_data');
        return redirect()->route('login')->with('success', 'Registration successful! Please wait for admin approval before logging in.');
    }
}