<?php

use Illuminate\Support\Facades\Route;
use Carbon\Carbon;
use App\Models\Announcement;

// --- CONTROLLERS ---
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\DocumentRequestController;
use App\Http\Controllers\User\UserProfileController;
use App\Http\Controllers\User\UserHomepageController;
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

Route::get('/', function () {
    $now = Carbon::today();
    $announcements = Announcement::where('status', 'active')
        ->where('start_date', '<=', $now)
        ->where('end_date', '>=', $now)
        ->latest()
        ->get();

    return view('landing', compact('announcements'));
})->name('landing');

Route::get('/privacy-policy', function () {
    return view('pages.privacy-policy');
})->name('privacy.policy');

// --- AUTHENTICATION ---
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// --- REGISTRATION ---
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register/step1', [RegisterController::class, 'processStep1'])->name('register.step1.submit');
Route::get('/register/back', [RegisterController::class, 'backToStep1'])->name('register.back');
Route::post('/register/submit', [RegisterController::class, 'register'])->name('register.submit');

// ========================================================================
// 2. LOGGED-IN RESIDENT ROUTES
// ========================================================================
Route::middleware(['auth'])->group(function () {

    // --- USER HOMEPAGE (Dashboard) ---
    // Points to: UserHomepageController@index
    // View: resources/views/user/homepage/index.blade.php
    Route::get('/home', [UserHomepageController::class, 'index'])
        ->name('home');

    // Alias redirect
    Route::get('/user-homepage', function () {
        return redirect()->route('home');
    });

    // Group all user-related routes
    Route::prefix('user')->name('user.')->group(function () {

        // --- USER PROFILE ---
        Route::get('/profile', [UserProfileController::class, 'index'])->name('profile');
        Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');

        // --- DOCUMENT REQUESTS ---
        Route::get('/document-requests', function () {
            return view('user.document-requests.index');
        })->name('document-requests.index');

        Route::post('/document-requests', [DocumentRequestController::class, 'store'])
            ->name('document-requests.store');

        // --- COMPLAINTS ---
        Route::get('/complaints', function () {
            return view('user.complaints.index');
        })->name('complaints.index');
        
        // If needed later:
        // Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
    });
});

// ========================================================================
// 3. ADMIN ROUTES
// ========================================================================
Route::middleware(['auth', 'check.admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // --- DASHBOARD ---
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // --- USERS MANAGEMENT ---
        Route::get('/users', [ResidentManagementController::class, 'index'])->name('users.index');
        Route::get('/users/{id}', [ResidentManagementController::class, 'show'])->name('users.show');

        // Actions
        Route::put('/users/{id}/accept', [ResidentManagementController::class, 'accept'])->name('users.accept');
        Route::put('/users/{id}/archive', [ResidentManagementController::class, 'archive'])->name('users.archive');
        Route::delete('/users/{id}', [ResidentManagementController::class, 'destroy'])->name('users.destroy');

        // --- DOCUMENT REQUESTS ---
        Route::get('/documents', [DocumentManagementController::class, 'showDocumentsPage'])->name('documents.page');

        // --- ANNOUNCEMENTS ---
        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    });
