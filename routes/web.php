<?php

use Illuminate\Support\Facades\Route;
use Carbon\Carbon;
use App\Models\Announcement;

// Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\DocumentRequestController;
use App\Http\Controllers\Admin\DashboardController; 
use App\Http\Controllers\Admin\ResidentManagementController; 
use App\Http\Controllers\Admin\DocumentManagementController; 
use App\Http\Controllers\Admin\OfficialController; 
use App\Http\Controllers\Admin\AnnouncementController; 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ========================================================================
// 1. PUBLIC ROUTES (No Login Required)
// ========================================================================

// --- LANDING PAGE (With Announcements) ---
Route::get('/', function () {
    $now = Carbon::today();
    
    // Fetch only Active & Ongoing announcements
    $announcements = Announcement::where('status', 'active')
                                 ->where('start_date', '<=', $now)
                                 ->where('end_date', '>=', $now)
                                 ->latest()
                                 ->get();

    return view('welcome', compact('announcements'));
})->name('landing');

// --- PRIVACY POLICY ---
Route::get('/privacy-policy', function () {
    return view('pages.privacy-policy');
})->name('privacy.policy');

// --- AUTHENTICATION ---
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// --- TWO-STEP REGISTRATION ---
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register/step1', [RegisterController::class, 'processStep1'])->name('register.step1.submit');
Route::get('/register/back', [RegisterController::class, 'backToStep1'])->name('register.back');
Route::post('/register/submit', [RegisterController::class, 'register'])->name('register.submit');


// ========================================================================
// 2. LOGGED-IN RESIDENT ROUTES
// ========================================================================
Route::middleware(['auth'])->group(function () {
    Route::get('/home', function () { return view('user-homepage'); })->name('home');
    Route::get('/user-homepage', function () { return view('user-homepage'); });
    Route::get('/user-profile', function () { return view('user-profile'); });
    
    // Document Requests
    Route::get('/user-document-request', function () { return view('user-document-request'); });
    Route::post('/user/document-request', [DocumentRequestController::class, 'store'])->name('user.document.store');
});


// ========================================================================
// 3. ADMIN WEB PAGES (The Views - HTML)
// ========================================================================
Route::middleware(['auth', 'check.admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Page
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Users Page
    Route::get('/users', [ResidentManagementController::class, 'showUsersPage'])->name('users.page'); 

    // Document Request Page
    Route::get('/documents', [DocumentManagementController::class, 'showDocumentsPage'])->name('documents.page'); 

    // --- ANNOUNCEMENT MANAGEMENT (No-JS Routes) ---
    // 1. Show the page (renamed to .index to match your view)
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    // 2. Save new announcement
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    // 3. Delete announcement
    Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
});


// ========================================================================
// 4. ADMIN API (The Data - JSON)
// ========================================================================
Route::middleware(['auth', 'check.admin'])->prefix('api/admin')->name('admin.api.')->group(function () {
    
    // Resident Management API
    Route::get('/residents', [ResidentManagementController::class, 'index'])->name('residents.index');
    Route::get('/residents/{user}', [ResidentManagementController::class, 'show'])->name('residents.show');
    Route::put('/residents/{user}/accept', [ResidentManagementController::class, 'accept'])->name('residents.accept');
    Route::put('/residents/{user}/archive', [ResidentManagementController::class, 'archive'])->name('residents.archive');
    Route::delete('/residents/{user}', [ResidentManagementController::class, 'destroy'])->name('residents.destroy');
    
    // Document Request API
    Route::get('/documents', [DocumentManagementController::class, 'index'])->name('documents.index');
    Route::put('/documents/{documentRequest}/status', [DocumentManagementController::class, 'updateStatus'])->name('documents.update_status');

    // Barangay Officials API
    Route::resource('officials', OfficialController::class);
});