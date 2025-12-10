<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// --- CONTROLLERS ---
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\UserProfileController;
use App\Http\Controllers\User\DocumentRequestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResidentManagementController;
use App\Http\Controllers\Admin\DocumentManagementController;
use App\Http\Controllers\Admin\AnnouncementController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ========================================================================
// 1. PUBLIC ROUTES
// ========================================================================
Route::get('/', function () { return view('landing'); })->name('landing');
Route::get('/privacy-policy', function () { return view('pages.privacy-policy'); })->name('privacy.policy');

// ========================================================================
// 2. AUTHENTICATION
// ========================================================================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ========================================================================
// 3. REGISTRATION
// ========================================================================
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register/step1', [RegisterController::class, 'processStep1'])->name('register.step1.submit');
Route::get('/register/back', [RegisterController::class, 'backToStep1'])->name('register.back');
Route::post('/register/submit', [RegisterController::class, 'register'])->name('register.submit');

// ========================================================================
// 4. RESIDENT ROUTES (Logged in Users)
// ========================================================================
Route::middleware(['auth'])->group(function () {
    
    // Homepage / Dashboard
    Route::get('/home', function () { 
        return view('user.homepage.index', ['user' => Auth::user()]); 
    })->name('home');
    
    Route::get('/user-homepage', function () { return redirect()->route('home'); });

    // Profile
    Route::get('/user-profile', [UserProfileController::class, 'index'])->name('user.profile');
    Route::put('/user-profile', [UserProfileController::class, 'update'])->name('user.profile.update');

    // Document Requests
    Route::get('/user-document-request', function () { 
        return view('user.document-requests.index'); 
    })->name('user.documents.index');
    
    Route::post('/user/document-request', [DocumentRequestController::class, 'store'])->name('user.document.store');

    // Complaints
    Route::get('/user-complaint', function () { 
        return view('user.complaints.index'); 
    })->name('user.complaints.index');
});

// ========================================================================
// 5. ADMIN ROUTES
// ========================================================================
Route::middleware(['auth', 'check.admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- USERS MANAGEMENT ---
    Route::get('/users', [ResidentManagementController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [ResidentManagementController::class, 'show'])->name('users.show');
    Route::put('/users/{user}/accept', [ResidentManagementController::class, 'accept'])->name('users.accept');
    Route::put('/users/{user}/archive', [ResidentManagementController::class, 'archive'])->name('users.archive');
    Route::delete('/users/{user}', [ResidentManagementController::class, 'destroy'])->name('users.destroy');

    // --- DOCUMENT REQUESTS ---
    Route::get('/documents', [DocumentManagementController::class, 'showDocumentsPage'])->name('documents.index');

    // --- ANNOUNCEMENTS ---
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');

    // --- COMPLAINTS ---
    Route::get('/complaints', function() { 
        return view('admin.complaints.index'); 
    })->name('complaints.index');

    // --- STAFFS ---
    Route::get('/staffs', function() { 
        return view('admin.staffs.index'); 
    })->name('staffs.index');

    // --- BARANGAY OFFICIALS ---
    Route::get('/brgy-officials', function() { 
        return view('admin.brgyOfficials.index'); 
    })->name('brgyOfficials.index');
    
    // --- REPORTS ---
    Route::get('/reports', function() {
        return view('admin.reports.index');
    })->name('reports.index');

    // --- AUDIT LOGS (Fixed: Added 's' to name) ---
    Route::get('/auditlogs', function() {
        return view('admin.auditlog.index');
    })->name('auditlogs.index');
});