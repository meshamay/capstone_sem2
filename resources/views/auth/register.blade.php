@extends('layouts.public')

@php
    $hideLayout = true;
@endphp

@section('content')

<div id="registration-container">
    <div class="relative min-h-screen w-full bg-cover bg-center" style="background-image: url('https://media.karousell.com/media/photos/products/2025/3/4/lot_for_sale_in_barangay_daang_1741074654_b1a72035');">
        <div class="absolute inset-0 z-10 bg-white/70"></div>
        <div class="relative z-20 flex min-h-screen w-full items-center justify-center p-4">
            <form id="registration-form" class="w-full" novalidate enctype="multipart/form-data">
                @csrf <div id="step-1" class="mx-auto max-w-4xl">
                    <div class="flex max-h-[90vh] flex-col overflow-hidden rounded-2xl bg-gray-100">
                        <div class="flex shrink-0 items-center bg-[#134573CC] p-4">
                            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Logo" class="mr-4 h-12 w-12 rounded-full">
                            <h1 class="font-barlow text-xl font-semibold text-[#FFFFFF]">Barangay Daang Bakal</h1>
                        </div>
                        <div class="overflow-y-auto p-6">
                            <h3 class="mb-4 text-2xl font-semibold text-[#000000]">PERSONAL INFORMATION</h3>
                            <p class="mb-4 text-sm text-[#000000]">All fields marked with <span class="text-[#F01136E6]">*</span> are required.</p>
                            <div class="grid grid-cols-1 gap-x-8 gap-y-4 md:grid-cols-2">
                                <div>
                                    <label for="last_name" class="mb-1 block text-sm font-medium text-[#000000]">Last Name <span class="text-[#F01136E6]">*</span></label>
                                    <input type="text" name="last_name" id="last_name" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-0" required>
                                </div>
                                <div class="row-span-3">
                                    <label for="photo-upload" id="photo-upload-label" class="relative flex h-full w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border-4 border-[#A2C4D9] bg-gray-200 transition hover:bg-gray-300">
                                        <div class="upload-placeholder-content text-center">
                                            <svg class="mx-auto h-10 w-10 text-[#66AABB]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.437 4h3.126a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                            <span class="mt-2 text-sm text-[#00000080]">Upload 1 x 1 Photo <span class="text-[#F01136E6]">*</span></span>
                                        </div>
                                    </label>
                                    <input id="photo-upload" name="photo" type="file" class="hidden" accept="image/*" required>
                                </div>
                                <div>
                                    <label for="first_name" class="mb-1 block text-sm font-medium text-[#000000]">First Name <span class="text-[#F01136E6]">*</span></label>
                                    <input type="text" name="first_name" id="first_name" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-0" required>
                                </div>
                                <div>
                                    <label for="middle_name" class="mb-1 block text-sm font-medium text-[#000000]">Middle Name</label>
                                    <input type="text" name="middle_name" id="middle_name" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-0">
                                </div>
                                <div>
                                    <label for="suffix" class="mb-1 block text-sm font-medium text-[#000000]">Suffix</label>
                                    <input type="text" name="suffix" id="suffix" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-0">
                                </div>
                                <div>
                                    <label for="gender" class="mb-1 block text-sm font-medium text-[#000000]">Gender <span class="text-[#F01136E6]">*</span></label>
                                    <select name="gender" id="gender" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 text-[#000000] invalid:text-gray-500 focus:outline-none focus:ring-0" required>
                                        <option value="" disabled selected>Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Non Binary">Non Binary</option>
                                        <option value="Prefer not to say">Prefer not to say</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="age" class="mb-1 block text-sm font-medium text-[#000000]">Age <span class="text-[#F01136E6]">*</span></label>
                                    <input type="number" name="age" id="age" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" required>
                                </div>
                                <div>
                                    <label for="civil_status" class="mb-1 block text-sm font-medium text-[#000000]">Civil Status <span class="text-[#F01136E6]">*</span></label>
                                    <select name="civil_status" id="civil_status" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 text-[#000000] invalid:text-gray-500 focus:outline-none focus:ring-0" required>
                                        <option value="" disabled selected>Select Civil Status</option>
                                        <option value="Single">Single</option>
                                        <option value="Married">Married</option>
                                        <option value="Widowed">Widowed</option>
                                        <option value="Divorced">Divorced</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="dob" class="mb-1 block text-sm font-medium text-[#000000]">Date of Birth <span class="text-[#F01136E6]">*</span></label>
                                    <input type="date" name="dob" id="dob" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 text-[#000000] invalid:text-gray-500 focus:outline-none focus:ring-0" required>
                                </div>
                                <div>
                                    <label for="citizenship" class="mb-1 block text-sm font-medium text-[#000000]">Citizenship</label>
                                    <input type="text" name="citizenship" id="citizenship" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-0">
                                </div>
                                <div>
                                    <label for="place_of_birth" class="mb-1 block text-sm font-medium text-[#000000]">Place of Birth <span class="text-[#F01136E6]">*</span></label>
                                    <input type="text" name="place_of_birth" id="place_of_birth" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-0" required>
                                </div>
                            </div>
                        </div>
                        <div class="flex shrink-0 justify-end gap-3 p-4">
                            <a href="/" class="rounded-lg bg-[#A2C4D9C7] px-3 py-1.5 text-sm font-semibold text-[#000000] flex items-center">CANCEL</a>
                            <button id="next-button" type="button" class="rounded-lg bg-[#A2C4D9C7] px-5 py-1.5 text-sm font-semibold text-[#000000]">NEXT</button>
                        </div>
                    </div>
                </div>

                <div id="step-2" class="mx-auto hidden max-w-4xl">
                    <div class="flex max-h-[90vh] flex-col overflow-hidden rounded-2xl bg-gray-100">
                        <div class="flex shrink-0 items-center bg-[#134573CC] p-4">
                            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Logo" class="mr-4 h-12 w-12 rounded-full">
                            <h1 class="font-barlow text-xl font-semibold text-[#FFFFFF]">Barangay Daang Bakal</h1>
                        </div>
                        <div class="overflow-y-auto p-6">
                            <h3 class="mb-4 text-2xl font-semibold text-[#000000]">CONTACT INFORMATION</h3>
                             <p class="mb-4 text-sm text-[#000000]">All fields marked with <span class="text-[#F01136E6]">*</span> are required.</p>
                            <div class="grid grid-cols-1 gap-x-8 gap-y-4 md:grid-cols-2">
                                <div class="flex flex-col space-y-4">
                                    <div>
                                        <label for="contact_number" class="mb-1 block text-sm font-medium text-[#000000]">Contact Number <span class="text-[#F01136E6]">*</span></label>
                                        <div class="relative">
                                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"><span>+63</span></div>
                                            <input type="tel" name="contact_number" id="contact_number" class="h-10 w-full rounded-md border border-gray-300 py-2 pl-12 pr-3 focus:outline-none focus:ring-0" maxlength="10" inputmode="numeric" required>
                                        </div>
                                    </div>
                                    <div>
                                        <label for="email" class="mb-1 block text-sm font-medium text-[#000000]">Email Address</label>
                                        <input type="email" name="email" id="email" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-0">
                                    </div>
                                </div>
                                <div class="flex flex-col space-y-4">
                                    <div class="grid grid-cols-2 gap-4">
                                        <label for="id-front-upload" id="id-front-label" class="relative flex h-36 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border-4 border-[#A2C4D9] bg-gray-200 text-center hover:bg-gray-300">
                                            <div class="upload-placeholder-content">
                                                <svg class="mx-auto h-8 w-8 text-[#66AABB]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" /></svg>
                                                <span class="mt-2 text-sm text-[#00000080]">Upload Front Photo <span class="text-[#F01136E6]">*</span></span>
                                            </div>
                                        </label>
                                        <input type="file" name="id_front" id="id-front-upload" class="hidden" accept="image/*" required>

                                        <label for="id-back-upload" id="id-back-label" class="relative flex h-36 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border-4 border-[#A2C4D9] bg-gray-200 text-center hover:bg-gray-300">
                                            <div class="upload-placeholder-content">
                                                <svg class="mx-auto h-8 w-8 text-[#66AABB]" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" /></svg>
                                                <span class="mt-2 text-sm text-[#00000080]">Upload Back Photo <span class="text-[#F01136E6]">*</span></span>
                                            </div>
                                        </label>
                                        <input type="file" name="id_back" id="id-back-upload" class="hidden" accept="image/*" required>
                                    </div>
                                    <p class="px-1 text-justify text-xs text-[#00000080]">All government-issued valid IDs are accepted. For students, present a School ID. For applicants below 5 years old, a Certificate of Live Birth is required. Accepted file formats are JPG or PNG, with a maximum file size of 5 MB.</p>
                                </div>
                                <div>
                                    <label for="address" class="mb-1 block text-sm font-medium text-[#000000]">House/Unit Number, Street <span class="text-[#F01136E6]">*</span></label>
                                    <input type="text" name="address" id="address" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-0" required>
                                </div>
                            </div>
                            <div class="pt-6">
                                <h3 class="mb-4 text-2xl font-semibold text-[#000000]">ACCOUNT CONFIRMATION</h3>
                                <div class="grid grid-cols-1 gap-x-6 gap-y-4 md:grid-cols-3">
                                    <div>
                                        <label for="username" class="mb-1 block text-sm font-medium text-[#000000]">User Name <span class="text-[#F01136E6]">*</span></label>
                                        <input type="text" name="username" id="username" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-0" required>
                                    </div>
                                    <div>
                                        <label for="password" class="mb-1 block text-sm font-medium text-[#000000]">Password <span class="text-[#F01136E6]">*</span></label>
                                        <input type="password" name="password" id="password" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-0" required>
                                    </div>
                                    <div>
                                        <label for="password_confirmation" class="mb-1 block text-sm font-medium text-[#000000]">Confirm Password <span class="text-[#F01136E6]">*</span></label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="h-10 w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-0" required>
                                    </div>
                                </div>
                                <p class="mt-2 text-xs text-[#00000080]">Password must be at least 8 characters long and include an uppercase letter, lowercase letter, number, and special character.</p>
                            </div>
                            <div class="mt-6 flex items-center">
                                <input id="agree" name="agree" type="checkbox" class="h-4 w-4 rounded text-[#000000] focus:ring-[#000000]" required>
                                <label for="agree" class="ml-2 block text-sm text-[#000000]">I have read and agree to the collection and use of my personal information as described in the
                                <a href="/privacy-policy" target="_blank" class="text-blue-600 underline">Privacy Policy</a>.</label>
                            </div>
                        </div>
                        <div class="flex shrink-0 justify-end gap-3 p-4">
                            <button id="back-button" type="button" class="rounded-lg bg-[#A2C4D9C7] px-5 py-1.5 text-sm font-semibold text-[#000000]">BACK</button>
                            <button id="submit-btn" type="submit" class="rounded-lg bg-[#239549C7] px-5 py-1.5 text-sm font-semibold uppercase tracking-wide text-[#000000]">SUBMIT REGISTRATION</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="success-page" class="hidden fixed inset-0 z-50">
    <div class="absolute inset-0 w-full h-full bg-cover bg-center" style="background-image: url('https://media.karousell.com/media/photos/products/2025/3/4/lot_for_sale_in_barangay_daang_1741074654_b1a72035');"></div>
    <div class="absolute inset-0 z-10 bg-white/70"></div>
    <div class="relative z-20 flex h-full w-full items-center justify-center p-4">
        <div class="bg-gray-100 w-full max-w-md rounded-2xl shadow-xl p-10 text-center">
            <div class="flex justify-center mb-4">
                <div class="w-20 h-20 rounded-full border-4 border-green-700 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-green-700" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                </div>
            </div>

            <h2 class="font-extrabold text-xl mb-3 text-[#000000] tracking-wide">
                Thank you for registering! Your information has been submitted successfully!
            </h2>

            <p class="text-sm text-[#000000] leading-relaxed mb-1">
                Please wait for the admins approval before you can access your account.
            </p>

            <p class="text-sm text-[#000000] leading-relaxed">
                You will receive an email or text message once your registration is approved.
            </p>
            <br>
            <button id="close-button"
                class="rounded-lg bg-[#A2C4D9C7] px-5 py-1.5 text-sm font-semibold text-[#000000]">
                CLOSE
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const registrationContainer = document.getElementById('registration-container');
        const successPage = document.getElementById('success-page');
        const registrationForm = document.getElementById('registration-form');
        const step1 = document.getElementById('step-1');
        const step2 = document.getElementById('step-2');

        // --- Image Preview Handler ---
        function createImagePreviewHandler(inputId, labelId) {
            const input = document.getElementById(inputId);
            const label = document.getElementById(labelId);
            if (!input || !label) return;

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

        // --- Field Validation ---
        function validateFields(fieldIds) {
            for (const id of fieldIds) {
                const field = document.getElementById(id);
                if (!field) continue;
                if (!field.checkValidity()) {
                    field.reportValidity();
                    return false;
                }
            }
            return true;
        }

        // Initialize Image Previews
        createImagePreviewHandler('photo-upload', 'photo-upload-label');
        createImagePreviewHandler('id-front-upload', 'id-front-label');
        createImagePreviewHandler('id-back-upload', 'id-back-label');

        // --- Step 1 Navigation ---
        document.getElementById('next-button').addEventListener('click', () => {
            const step1Fields = ['last_name', 'first_name', 'photo-upload', 'gender', 'age', 'civil_status', 'dob', 'place_of_birth'];
            if (validateFields(step1Fields)) {
                step1.classList.add('hidden');
                step2.classList.remove('hidden');
            }
        });

        // --- Back Navigation ---
        document.getElementById('back-button').addEventListener('click', () => {
            step2.classList.add('hidden');
            step1.classList.remove('hidden');
        });

        // --- FORM SUBMISSION (UPDATED FOR DATABASE SAVING) ---
        registrationForm.addEventListener('submit', function (event) {
            event.preventDefault(); // Stop page reload

            // Validate Step 2 Fields
            const step2Fields = ['contact_number', 'id-front-upload', 'id-back-upload', 'address', 'username', 'password', 'password_confirmation', 'agree'];
            if (!validateFields(step2Fields)) {
                return;
            }

            // 1. Prepare Data
            const formData = new FormData(this);
            const submitBtn = document.getElementById('submit-btn');
            const originalText = submitBtn.innerText;

            // 2. Show Loading State
            submitBtn.innerText = "PROCESSING...";
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');

            // 3. Send to Laravel Backend
            // We use the URL path we defined in routes/web.php
            fetch('/register/submit', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}', // Blade injects the token here
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // SUCCESS: Show the modal
                    registrationContainer.classList.add('hidden');
                    successPage.classList.remove('hidden');
                } else {
                    // ERROR: Show validation messages
                    let errorMessage = 'Registration failed:\n';
                    if (data.errors) {
                        for (const [key, messages] of Object.entries(data.errors)) {
                            errorMessage += `• ${messages[0]}\n`;
                        }
                    } else {
                        errorMessage += data.message || 'Unknown error';
                    }
                    alert(errorMessage);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('A system error occurred. Please check your internet connection or try again later.');
            })
            .finally(() => {
                // Reset Button
                submitBtn.innerText = originalText;
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            });
        });

        // --- Close Success Modal ---
        document.getElementById('close-button').addEventListener('click', () => {
            window.location.href = '/'; // Redirect to home/login
        });

        // --- Numeric Input Restrictions ---
        ['age', 'contact_number'].forEach(id => {
            const inputElement = document.getElementById(id);
            if (inputElement) {
                inputElement.addEventListener('input', (e) => {
                    e.target.value = e.target.value.replace(/\D/g, '');
                });
            }
        });
    });
</script>
@endsection
