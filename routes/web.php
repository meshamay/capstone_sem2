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

// AUTH
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// REGISTRATION
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register/step1', [RegisterController::class, 'processStep1'])->name('register.step1.submit');
Route::get('/register/back', [RegisterController::class, 'backToStep1'])->name('register.back');
Route::post('/register/submit', [RegisterController::class, 'register'])->name('register.submit');

// ---------------------- LOGGED-IN RESIDENT ROUTES ----------------------
Route::middleware(['auth'])->group(function () {
    Route::get('/home', function () {
        return view('user-homepage');
    })->name('home');

    Route::get('/user-homepage', function () {
        return view('user-homepage');
    });

    Route::get('/user-profile', function () {
        return view('user-profile');
    });

    Route::get('/user-document-request', function () {
        return view('user-document-request');
    });
    //Route::post('/user/document-request', [DocumentRequestController::class, 'store'])->name('user.document.store');
});

// ---------------------- ADMIN ROUTES ----------------------
Route::middleware(['auth', 'check.admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User Management
    Route::get('/users', [ResidentManagementController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [ResidentManagementController::class, 'show'])->name('users.show');
    Route::put('/users/{id}/accept', [ResidentManagementController::class, 'accept'])->name('users.accept');
    Route::put('/users/{id}/archive', [ResidentManagementController::class, 'archive'])->name('users.archive');
    Route::delete('/users/{id}', [ResidentManagementController::class, 'destroy'])->name('users.destroy');

    // Document Requests
    Route::get('/documents', [DocumentManagementController::class, 'showDocumentsPage'])->name('documents.page');

    // Announcements
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
});

