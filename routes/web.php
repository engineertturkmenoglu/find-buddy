<?php

use App\Http\Controllers\ActivityPostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuddyRequestController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\Admin\ActivityPostController as AdminActivityPostController;
use App\Http\Controllers\Admin\BuddyRequestController as AdminBuddyRequestController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store')->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store')->middleware('throttle:5,1');
});

Route::get('/', [LandingController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/posts', [ActivityPostController::class, 'store'])->name('posts.store')->middleware('throttle:10,1');
    Route::post('/posts/{activityPost}/close', [ActivityPostController::class, 'close'])->name('posts.close');
    Route::post('/requests', [BuddyRequestController::class, 'store'])->name('requests.store')->middleware('throttle:20,1');
    Route::post('/requests/{buddyRequest}/respond', [BuddyRequestController::class, 'respond'])->name('requests.respond');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store')->middleware('throttle:30,1');
    Route::post('/follow', [FollowController::class, 'store'])->name('follow.store');
    Route::post('/follow/{follow}/accept', [FollowController::class, 'accept'])->name('follow.accept');
    Route::post('/follow/{follow}/reject', [FollowController::class, 'reject'])->name('follow.reject');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store')->middleware('throttle:5,60');
    Route::get('/profil/{user}', [UserProfileController::class, 'show'])->name('profile.show');
});

/* Admin panel */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
    Route::put('/complaints/{complaint}', [AdminComplaintController::class, 'update'])->name('complaints.update');
    Route::get('/posts', [AdminActivityPostController::class, 'index'])->name('posts.index');
    Route::get('/buddy-requests', [AdminBuddyRequestController::class, 'index'])->name('buddy-requests.index');
});
