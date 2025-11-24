@extends('layouts.app')

@section('content')
<div class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-12 max-w-4xl">
        
        {{-- Header --}}
        <div class="flex items-center mb-8">
            <img src="https://tse2.mm.bing.net/th/id/OIP._bP7eQwOSrZjwv-doDDsWAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="Barangay Logo" class="h-16 w-16 rounded-full mr-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Privacy Policy</h1>
                <p class="text-gray-600">Barangay Daang Bakal Recording System</p>
            </div>
        </div>

        {{-- Policy Content --}}
        <div class="bg-white p-8 rounded-lg shadow-md prose max-w-none">
            <p class="text-sm text-gray-600">Last updated: November 17, 2025</p>

            <h2>1. Introduction</h2>
            <p>Welcome to the Barangay Daang Bakal Recording System. We are committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your personal information when you use our system to register, request documents, or file complaints.</p>

            <h2>2. Information We Collect</h2>
            <p>We collect personally identifiable information that you voluntarily provide to us when you register on the system. The information we collect includes:</p>
            <ul>
                <li><strong>Personal Details:</strong> Full name, age, gender, date of birth, place of birth, and civil status.</li>
                <li><strong>Contact Information:</strong> Home address, contact number, and email address.</li>
                <li><strong>Account Credentials:</strong> Username and password.</li>
                <li><strong>Proof of Identity:</strong> Scanned copies or photos of your valid IDs (e.g., 1x1 photo, front and back of government-issued ID).</li>
            </ul>

            <h2>3. How We Use Your Information</h2>
            <p>We use the information we collect to:</p>
            <ul>
                <li>Verify your identity and confirm your residency within Barangay Daang Bakal.</li>
                <li>Create and manage your account.</li>
                <li>Process your document requests (e.g., Barangay Clearance, Certificate of Indigency).</li>
                <li>Record and manage complaints you file.</li>
                <li>Communicate with you regarding your requests, account status, or other official announcements.</li>
                <li>Maintain accurate and up-to-date resident records as required by law.</li>
            </ul>

            <h2>4. Data Security</h2>
            <p>We implement a variety of administrative and technical security measures to maintain the safety of your personal information. Your data is stored in a secured database and is only accessible by authorized barangay officials and system administrators who are required to keep this information confidential.</p>

            <h2>5. Data Sharing and Disclosure</h2>
            <p>We do not sell, trade, or otherwise transfer your personally identifiable information to outside parties. This does not include trusted third parties who assist us in operating our system, so long as those parties agree to keep this information confidential. We may also release your information when we believe release is appropriate to comply with the law or protect our rights, property, or safety.</p>

            <h2>6. Your Rights</h2>
            <p>You have the right to access, review, and correct your personal information stored in our system. You may do so by logging into your user profile or by visiting the barangay hall in person.</p>

            <h2>7. Contact Us</h2>
            <p>If you have any questions or concerns regarding this privacy policy or our data practices, please contact the Barangay Daang Bakal office.</p>

            <hr>
            <p class="text-center text-sm text-gray-700">
                By clicking "I agree" on the registration form, you acknowledge that you have read and understood this Privacy Policy.
            </p>

             <div class="text-center mt-8">
                <a href="{{ url()->previous() }}" class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">Go Back</a>
            </div>
        </div>

    </div>
</div>
@endsection