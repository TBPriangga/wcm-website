<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDailyWordController;
use App\Http\Controllers\Admin\AdminSermonController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DailyWordController;
use App\Http\Controllers\SermonController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

// ============================================
// PUBLIC ROUTES
// ============================================

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// About
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Daily Word Routes
Route::get('/daily-word', [DailyWordController::class, 'index'])->name('daily-word.index');
Route::get('/daily-word/{id}', [DailyWordController::class, 'show'])->name('daily-word.show');

// Sermon Routes
Route::get('/sermons', [SermonController::class, 'index'])->name('sermons.index');
Route::get('/sermons/series/{id}', [SermonController::class, 'showSeries'])->name('sermons.series');
Route::get('/sermons/{id}', [SermonController::class, 'show'])->name('sermons.show');

// Event Routes
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');

// ============================================
// AUTH ROUTES (Guest Only)
// ============================================
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    // Register
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    // Forgot Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    
    // Reset Password
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

// ============================================
// AUTH ROUTES (Authenticated Only)
// ============================================
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto'])->name('profile.photo');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
    
    // Notification Routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    
    // Form Routes
    Route::get('/forms/baptism', [FormController::class, 'baptism'])->name('forms.baptism');
    Route::post('/forms/baptism', [FormController::class, 'submitBaptism']);
    
    Route::get('/forms/wedding', [FormController::class, 'wedding'])->name('forms.wedding');
    Route::post('/forms/wedding', [FormController::class, 'submitWedding']);
    
    Route::get('/forms/child-dedication', [FormController::class, 'childDedication'])->name('forms.child-dedication');
    Route::post('/forms/child-dedication', [FormController::class, 'submitChildDedication']);
    
    Route::get('/forms/prayer-request', [FormController::class, 'prayerRequest'])->name('forms.prayer-request');
    Route::post('/forms/prayer-request', [FormController::class, 'submitPrayerRequest']);
    
    Route::get('/forms/counseling', [FormController::class, 'counseling'])->name('forms.counseling');
    Route::post('/forms/counseling', [FormController::class, 'submitCounseling']);
});

// ============================================
// ADMIN ROUTES
// ============================================
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::resource('users', AdminUserController::class);
    
    // Daily Word Management
    Route::resource('daily-words', AdminDailyWordController::class);
    
    // Sermon Management
    Route::resource('sermons', AdminSermonController::class);
    
    // Event Management
    Route::resource('events', AdminEventController::class);
});