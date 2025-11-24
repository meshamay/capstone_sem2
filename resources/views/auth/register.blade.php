@extends('layouts.app')

@section('content')

<div id="registration-container">
    <div class="relative min-h-screen w-full bg-cover bg-center" style="background-image: url('https://media.karousell.com/media/photos/products/2025/3/4/lot_for_sale_in_barangay_daang_1741074654_b1a72035');">
        <div class="absolute inset-0 z-10 bg-white/70"></div>
        <div class="relative z-20 flex min-h-screen w-full items-center justify-center p-4">
            
            <div class="w-full max-w-4xl">
                {{-- Global Error Display (For session issues) --}}
                @if (session('session_error'))
                    <div class="mb-4 p-4 rounded-lg bg-red-100 border border-red-400 text-red-700">
                        <p class="font-semibold">Error:</p>
                        <ul class="list-disc list-inside text-sm mt-1">
                            <li>{{ session('session_error') }}</li>
                        </ul>
                    </div>
                @endif

                {{-- STEP 1 FORM: Only visible when $step is 1 --}}
                @if (!isset($step) || $step == 1)
                    {{-- This form submits to the 'processStep1' method --}}
                    <form id="step-1-form" class="w-full" action="{{ route('register.step1.submit') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div id="step-1" class="mx-auto max-w-4xl">
                            {{-- *** UPDATED THIS LINE *** --}}
                            <div class="flex flex-col rounded-2xl bg-[#F7F2EB] max-h-[90vh] overflow-hidden">
                                <div class="flex shrink-0 items-center bg-[#134573CC] p-4">
                                    <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Logo" class="mr-4 h-12 w-12 rounded-full">
                                    <h1 class="font-barlow text-xl font-semibold text-[#FFFFFF]">Barangay Daang Bakal (Step 1 of 2)</h1>
                                </div>
                                <div class="overflow-y-auto p-6">
                                    <h3 class="mb-4 text-2xl font-semibold text-[#000000]">PERSONAL INFORMATION</h3>
                                    <p class="mb-4 text-sm text-[#000000]">All fields marked with <span class="text-[#F01136E6]">*</span> are required.</p>
                                    <div class="grid grid-cols-1 gap-x-8 gap-y-4 md:grid-cols-2">
                                        
                                        {{-- Last Name --}}
                                        <div>
                                            <label for="last_name" class="mb-1 block text-sm font-medium text-[#000000]">Last Name <span class="text-[#F01136E6]">*</span></label>
                                            <input type="text" name="last_name" id="last_name" class="h-10 w-full rounded-md border @error('last_name') border-red-500 @else border-gray-300 @enderror px-3 py-2 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" required value="{{ old('last_name') }}">
                                            @error('last_name')
                                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        {{-- Photo Upload --}}
                                        <div class="row-span-3">
                                            <label for="photo-upload" id="photo-upload-label" class="relative flex h-full min-h-[150px] w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border-4 @error('photo') border-red-500 @else border-[#A2C4D9] @enderror bg-gray-200 transition hover:bg-gray-300">
                                                <div class="upload-placeholder-content text-center">
                                                    <svg class="mx-auto h-10 w-10 text-[#66AABB]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.437 4h3.126a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                    <span class="mt-2 text-sm text-[#00000080]">Upload 1 x 1 Photo <span class="text-[#F01136E6]">*</span></span>
                                                </div>
                                            </label>
                                            <input id="photo-upload" name="photo" type="file" class="hidden" accept="image/*" required> 
                                            @error('photo')
                                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        {{-- First Name --}}
                                        <div>
                                            <label for="first_name" class="mb-1 block text-sm font-medium text-[#000000]">First Name <span class="text-[#F01136E6]">*</span></label>
                                            <input type="text" name="first_name" id="first_name" class="h-10 w-full rounded-md border @error('first_name') border-red-500 @else border-gray-300 @enderror px-3 py-2 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" required value="{{ old('first_name') }}">
                                            @error('first_name')
                                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        {{-- Middle Name --}}
                                        <div>
                                            <label for="middle_name" class="mb-1 block text-sm font-medium text-[#000000]">Middle Name</label>
                                            <input type="text" name="middle_name" id="middle_name" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" value="{{ old('middle_name') }}">
                                            @error('middle_name')
                                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        {{-- Suffix --}}
                                        <div>
                                            <label for="suffix" class="mb-1 block text-sm font-medium text-[#000000]">Suffix</label>
                                            <input type="text" name="suffix" id="suffix" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" value="{{ old('suffix') }}">
                                            @error('suffix')
                                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        {{-- Gender --}}
                                        <div>
                                            <label for="gender" class="mb-1 block text-sm font-medium text-[#000000]">Gender <span class="text-[#F01136E6]">*</span></label>
                                            <select name="gender" id="gender" class="h-10 w-full rounded-md border @error('gender') border-red-500 @else border-gray-300 @enderror px-3 py-2 text-[#000000] invalid:text-gray-500 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" required>
                                                <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Select Gender</option>
                                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                                <option value="Non Binary" {{ old('gender') == 'Non Binary' ? 'selected' : '' }}>Non Binary</option>
                                                <option value="Prefer not to say" {{ old('gender') == 'Prefer not to say' ? 'selected' : '' }}>Prefer not to say</option>
                                            </select>
                                            @error('gender')
                                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        {{-- Age --}}
                                        <div>
                                            <label for="age" class="mb-1 block text-sm font-medium text-[#000000]">Age <span class="text-[#F01136E6]">*</span></label>
                                            <input type="number" name="age" id="age" class="h-10 w-full rounded-md border @error('age') border-red-500 @else border-gray-300 @enderror px-3 py-2 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" required value="{{ old('age') }}">
                                            @error('age')
                                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        {{-- Civil Status --}}
                                        <div>
                                            <label for="civil_status" class="mb-1 block text-sm font-medium text-[#000000]">Civil Status <span class="text-[#F01136E6]">*</span></label>
                                            <select name="civil_status" id="civil_status" class="h-10 w-full rounded-md border @error('civil_status') border-red-500 @else border-gray-300 @enderror px-3 py-2 text-[#000000] invalid:text-gray-500 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" required>
                                                <option value="" disabled {{ old('civil_status') ? '' : 'selected' }}>Select Civil Status</option>
                                                <option value="Single" {{ old('civil_status') == 'Single' ? 'selected' : '' }}>Single</option>
                                                <option value="Married" {{ old('civil_status') == 'Married' ? 'selected' : '' }}>Married</option>
                                                <option value="Widowed" {{ old('civil_status') == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                                <option value="Divorced" {{ old('civil_status') == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                            </select>
                                            @error('civil_status')
                                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        {{-- Date of Birth --}}
                                        <div>
                                            <label for="birthdate" class="mb-1 block text-sm font-medium text-[#000000]">Date of Birth <span class="text-[#F01136E6]">*</span></label>
                                            <input type="date" name="birthdate" id="birthdate" class="h-10 w-full rounded-md border @error('birthdate') border-red-500 @else border-gray-300 @enderror px-3 py-2 text-[#000000] invalid:text-gray-500 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" required value="{{ old('birthdate') }}">
                                            @error('birthdate')
                                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        {{-- Citizenship --}}
                                        <div>
                                            <label for="citizenship" class="mb-1 block text-sm font-medium text-[#000000]">Citizenship</label>
                                            <input type="text" name="citizenship" id="citizenship" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" value="{{ old('citizenship') }}">
                                            @error('citizenship')
                                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        {{-- Place of Birth --}}
                                        <div>
                                            <label for="place_of_birth" class="mb-1 block text-sm font-medium text-[#000000]">Place of Birth <span class="text-[#F01136E6]">*</span></label>
                                            <input type="text" name="place_of_birth" id="place_of_birth" class="h-10 w-full rounded-md border @error('place_of_birth') border-red-500 @else border-gray-300 @enderror px-3 py-2 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" required value="{{ old('place_of_birth') }}">
                                            @error('place_of_birth')
                                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="flex shrink-0 justify-end gap-3 p-4">
                                    <a href="{{ route('login') }}" class="rounded-lg bg-[#A2C4D9C7] px-3 py-1.5 text-sm font-semibold text-[#000000]">CANCEL</a>
                                    {{-- NEXT Button submits the Step 1 form --}}
                                    <button type="submit" class="rounded-lg bg-[#A2C4D9C7] px-5 py-1.5 text-sm font-semibold text-[#000000]">NEXT</button>
                                </div>
                            </div>
                        </div>
                    </form>
                @endif

                {{-- STEP 2 FORM: Only visible when $step is 2 (i.e., session data exists) --}}
                @if (isset($step) && $step == 2)
                    {{-- This form submits to the final 'register' method --}}
                    <form id="step-2-form" class="w-full" action="{{ route('register.submit') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div id="step-2" class="mx-auto max-w-4xl">
                            {{-- *** UPDATED THIS LINE *** --}}
                            <div class="flex flex-col rounded-2xl bg-[#F7F2EB] max-h-[90vh] overflow-hidden">
                                <div class="flex shrink-0 items-center bg-[#134573CC] p-4">
                                    <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Logo" class="mr-4 h-12 w-12 rounded-full">
                                    <h1 class="font-barlow text-xl font-semibold text-[#FFFFFF]">Barangay Daang Bakal (Step 2 of 2)</h1>
                                </div>
                                <div class="overflow-y-auto p-6">
                                    <h3 class="mb-4 text-2xl font-semibold text-[#000000]">CONTACT INFORMATION</h3>
                                    <p class="mb-4 text-sm text-[#000000]">All fields marked with <span class="text-[#F01136E6]">*</span> are required.</p>
                                    <div class="grid grid-cols-1 gap-x-8 gap-y-4 md:grid-cols-2">
                                        <div class="flex flex-col space-y-4">
                                            
                                            {{-- Contact Number --}}
                                            <div>
                                                <label for="contact_number" class="mb-1 block text-sm font-medium text-[#000000]">Contact Number <span class="text-[#F01136E6]">*</span></label>
                                                <div class="relative">
                                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><span>+63</span></div>
                                                    <input type="tel" name="contact_number" id="contact_number" class="h-10 w-full rounded-md border @error('contact_number') border-red-500 @else border-gray-300 @enderror py-2 pl-12 pr-3 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" maxlength="10" inputmode="numeric" required value="{{ old('contact_number') }}">
                                                </div>
                                                @error('contact_number')
                                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            {{-- Email Address --}}
                                            <div>
                                                <label for="email" class="mb-1 block text-sm font-medium text-[#000000]">Email Address</label>
                                                <input type="email" name="email" id="email" class="h-10 w-full rounded-md border @error('email') border-red-500 @else border-gray-300 @enderror px-3 py-2 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" value="{{ old('email') }}">
                                                @error('email')
                                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="flex flex-col space-y-4">
                                            {{-- ID Front/Back Uploads --}}
                                            <div class="grid grid-cols-2 gap-4">
                                                
                                                {{-- ID Front --}}
                                                <div>
                                                    <label for="id-front-upload" id="id-front-label" class="relative flex h-36 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border-4 @error('id_front') border-red-500 @else border-[#A2C4D9] @enderror bg-gray-200 text-center hover:bg-gray-300">
                                                        <div class="upload-placeholder-content">
                                                            <svg class="mx-auto h-8 w-8 text-[#66AABB]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" /></svg>
                                                            <span class="mt-2 text-sm text-[#00000080]">Upload ID Front <span class="text-[#F01136E6]">*</span></span>
                                                        </div>
                                                    </label>
                                                    <input type="file" name="id_front" id="id-front-upload" class="hidden" accept="image/*" required>
                                                    @error('id_front')
                                                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                                    @enderror
                                                </div>

                                                {{-- ID Back --}}
                                                <div>
                                                    <label for="id-back-upload" id="id-back-label" class="relative flex h-36 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border-4 @error('id_back') border-red-500 @else border-[#A2C4D9] @enderror bg-gray-200 text-center hover:bg-gray-300">
                                                        <div class="upload-placeholder-content">
                                                            <svg class="mx-auto h-8 w-8 text-[#66AABB]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" /></svg>
                                                            <span class="mt-2 text-sm text-[#00000080]">Upload ID Back <span class="text-[#F01136E6]">*</span></span>
                                                        </div>
                                                    </label>
                                                    <input type="file" name="id_back" id="id-back-upload" class="hidden" accept="image/*" required>
                                                    @error('id_back')
                                                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                            
                                            <p class="px-1 text-justify text-xs text-[#00000080]">All government-issued valid IDs are accepted...</p>
                                        </div>

                                        {{-- Address --}}
                                        <div>
                                            <label for="address" class="mb-1 block text-sm font-medium text-[#000000]">House/Unit Number, Street <span class="text-[#F01136E6]">*</span></label>
                                            <input type="text" name="address" id="address" class="h-10 w-full rounded-md border @error('address') border-red-500 @else border-gray-300 @enderror px-3 py-2 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" required value="{{ old('address') }}">
                                            @error('address')
                                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="pt-6">
                                        <h3 class="mb-4 text-2xl font-semibold text-[#000000]">ACCOUNT CONFIRMATION</h3>
                                        <div class="grid grid-cols-1 gap-x-6 gap-y-4 md:grid-cols-3">
                                            
                                            {{-- Username --}}
                                            <div>
                                                <label for="username" class="mb-1 block text-sm font-medium text-[#000000]">User Name <span class="text-[#F01136E6]">*</span></label>
                                                <input type="text" name="username" id="username" class="h-10 w-full rounded-md border @error('username') border-red-500 @else border-gray-300 @enderror px-3 py-2 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" required value="{{ old('username') }}">
                                                @error('username')
                                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            
                                            {{-- Password --}}
                                            <div>
                                                <label for="password" class="mb-1 block text-sm font-medium text-[#000000]">Password <span class="text-[#F01136E6]">*</span></label>
                                                <input type="password" name="password" id="password" class="h-10 w-full rounded-md border @error('password') border-red-500 @else border-gray-300 @enderror px-3 py-2 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" required>
                                                @error('password')
                                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            
                                            {{-- Confirm Password --}}
                                            <div>
                                                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-[#000000]">Confirm Password <span class="text-[#F01136E6]">*</span></label>
                                                <input type="password" name="password_confirmation" id="password_confirmation" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 transition duration-150 focus:border-blue-500 focus:ring-2 focus:ring-blue-300" required>
                                            </div>
                                        </div>
                                        <p class="mt-2 text-xs text-[#00000080]">Password must be at least 8 characters long...</p>
                                    </div>
                                    
                                    {{-- Agreement Checkbox --}}
                                    <div class="mt-6">
                                        <div class="flex items-center">
                                            <input id="agree" name="agree" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" required {{ old('agree') ? 'checked' : '' }}>
                                            <label for="agree" class="ml-2 block text-sm text-[#0D0D0D]">I have read and agree to the collection and use of my personal information as described in the
                                            <a href="{{ route('privacy.policy') }}" target="_blank" class="text-blue-600 underline">Privacy Policy</a>.</label>
                                        </div>
                                        @error('agree')
                                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="flex shrink-0 justify-between gap-3 p-4">
                                    {{-- Back Button: Uses a GET link (styled as a button) to the 'back' route --}}
                                    <a href="{{ route('register.back') }}" class="rounded-lg bg-[#A2C4D9C7] px-5 py-1.5 text-sm font-semibold text-[#000000]">BACK</a>

                                    {{-- Submit Button for Step 2 --}}
                                    <button type="submit" class="rounded-lg bg-[#239549C7] px-5 py-1.5 text-sm font-semibold uppercase tracking-wide text-[#000000]">SUBMIT REGISTRATION</button>
                                </div>
                            </div>
                        </div>
                    </form>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection

{{-- PUSH SCRIPT FOR IMAGE PREVIEWS --}}
@push('scripts')
<script>
    function createImagePreviewHandler(inputId, labelId) {
        const input = document.getElementById(inputId);
        const label = document.getElementById(labelId);
        
        if (!input || !label) {
            console.warn(`Image preview elements not found for: ${inputId}, ${labelId}`);
            return;
        }

        input.addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                label.innerHTML = `<img src="${e.target.result}" class="absolute inset-0 h-full w-full rounded-lg object-cover">`;
                label.classList.remove('items-center', 'justify-center');
                label.classList.add('p-0');
            };
            reader.readAsDataURL(file);
        });
    }

    // Initialize the previews for all three photo upload fields
    document.addEventListener('DOMContentLoaded', function () {
        createImagePreviewHandler('photo-upload', 'photo-upload-label');
        createImagePreviewHandler('id-front-upload', 'id-front-label');
        createImagePreviewHandler('id-back-upload', 'id-back-label');
    });
</script>
@endpush