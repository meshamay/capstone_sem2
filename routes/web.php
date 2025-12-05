<?php

use Illuminate\Support\Facades\Route;
use Carbon\Carbon;
use App\Models\Announcement;

// Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\DocumentRequestController;
use App\Http\Controllers\Admin\DashboardController;
// Note: Ensure this controller name matches your actual file (UserController vs ResidentManagementController)
use App\Http\Controllers\Admin\ResidentManagementController;
use App\Http\Controllers\Admin\DocumentManagementController;
use App\Http\Controllers\Admin\OfficialController;
use App\Http\Controllers\Admin\AnnouncementController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ---------------------- PUBLIC ROUTES ----------------------
Route::get('/', function () {
    $now = Carbon::today();

    $announcements = Announcement::where('status', 'active')
        ->where('start_date', '<=', $now)
        ->where('end_date', '>=', $now)
        ->latest()
        ->get();

    return view('welcome', compact('announcements'));
})->name('landing');

Route::get('/privacy-policy', function () {
    return view('pages.privacy-policy');
})->name('privacy.policy');

// ---------------------- AUTH ROUTES ----------------------
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ---------------------- REGISTRATION ROUTES ----------------------
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');

// We don't need step1/back routes anymore because JS handles the tabs.
// We only need the final submit route pointing to our new 'registerUser' method.
Route::post('/register/submit', [RegisterController::class, 'registerUser'])->name('register.submit');

// ---------------------- LOGGED-IN RESIDENT ROUTES ----------------------
Route::middleware(['auth'])->group(function () {

    // 1. PRIMARY USER HOMEPAGE (Homepage button on login redirects here)
    Route::get('/home', function () {
        return view('user.homepage.index');
    })->name('home'); // <- Used by LoginController

    // Secondary route for the homepage (If needed)
    Route::get('/user-homepage', function () {
        return view('user.homepage.index');
    });

    // 2. USER PROFILE
    Route::get('/user/profile', function () {
        return view('user-profile'); // Assuming your file is resources/views/user-profile.blade.php
    })->name('user.profile');

    // 3. DOCUMENT REQUESTS DASHBOARD (Connected to homepage link)
    Route::get('/user/document-requests', function () {
        // Maps to: resources/views/user/document-requests/index.blade.php
        return view('user.document-requests.index');
    })->name('user.documents.index');

    // 4. COMPLAINTS DASHBOARD (Connected to homepage link)
    Route::get('/user/complaints', function () {
        // Maps to: resources/views/user/complaints/index.blade.php
        return view('user.complaints.index');
    })->name('user.complaints.index');

    // If you add a POST route for document submission later:
    // Route::post('/user/document-request/store', [DocumentRequestController::class, 'store'])->name('user.document.store');

});

// ---------------------- ADMIN ROUTES ----------------------
Route::middleware(['auth', 'check.admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ---------------------- USER MANAGEMENT ----------------------
    // Note: Make sure ResidentManagementController matches the 'UserController' code you shared earlier.
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [ResidentManagementController::class, 'index'])->name('index');
        Route::get('{user}', [ResidentManagementController::class, 'show'])->name('show');

        // Actions
        Route::patch('{user}/approve', [ResidentManagementController::class, 'approve'])->name('approve');
        Route::patch('{user}/reject', [ResidentManagementController::class, 'reject'])->name('reject');

        // Changed to DELETE to match the form method in the Modal
        Route::delete('{user}/archive', [ResidentManagementController::class, 'archive'])->name('archive');

        // Permanent Delete
        Route::delete('{user}', [ResidentManagementController::class, 'destroy'])->name('destroy');
    });

    // ---------------------- DOCUMENT MANAGEMENT ----------------------
    Route::get('/documents', [DocumentManagementController::class, 'showDocumentsPage'])->name('documents.page');

    // ---------------------- ANNOUNCEMENTS ----------------------
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
});
