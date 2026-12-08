<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\LostItemController;
use App\Http\Controllers\Api\FoundItemController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ClaimController;
use App\Http\Controllers\Api\VerificationController;
use App\Http\Controllers\Api\AIMatchController;

// ==========================
// Authentication
// ==========================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/profile/{id}', [AuthController::class, 'profile']);

Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/change-password', [AuthController::class, 'changePassword']);
Route::post('/update-profile', [AuthController::class, 'updateProfile']);
Route::post('/upload-profile-picture', [AuthController::class, 'uploadProfilePicture']);

// ==========================
// Active Administrator Contacts
// ==========================
// Returns the names and email addresses of active administrators.
Route::get('/active-admins', [AuthController::class, 'activeAdminContact']);

// ==========================
// User Online/Offline Activity Tracking
// ==========================
Route::post('/user/heartbeat', [AuthController::class, 'heartbeat']);

// ==========================
// Lost Items
// ==========================
Route::post('/lost-items', [LostItemController::class, 'store']);
Route::get('/lost-items', [LostItemController::class, 'index']);

// Browse route must be before {id}.
Route::get('/lost-items/browse', [LostItemController::class, 'browse']);

Route::get('/lost-items/{id}', [LostItemController::class, 'show']);
Route::put('/lost-items/{id}', [LostItemController::class, 'update']);
Route::delete('/lost-items/{id}', [LostItemController::class, 'destroy']);

// ==========================
// Found Items
// ==========================
Route::post('/found-items', [FoundItemController::class, 'store']);
Route::get('/found-items', [FoundItemController::class, 'index']);

// Browse route must be before {id}.
Route::get('/found-items/browse', [FoundItemController::class, 'browse']);

Route::get('/found-items/{id}', [FoundItemController::class, 'show']);
Route::put('/found-items/{id}', [FoundItemController::class, 'update']);
Route::delete('/found-items/{id}', [FoundItemController::class, 'destroy']);

// ==========================
// Notifications
// ==========================
Route::get('/notifications', [NotificationController::class, 'index']);
Route::post('/notifications', [NotificationController::class, 'store']);

// ==========================
// Claims
// ==========================
Route::get('/claims', [ClaimController::class, 'index']);
Route::post('/claims', [ClaimController::class, 'store']);
Route::get('/claims/{id}', [ClaimController::class, 'show']);
Route::post('/claims/{id}/received', [ClaimController::class, 'markReceived']);

// ==========================
// Verifications
// ==========================
Route::get('/verifications', [VerificationController::class, 'index']);
Route::post('/verifications', [VerificationController::class, 'store']);

// Admin approves or rejects a verification request.
Route::put('/verifications/{id}/status', [VerificationController::class, 'updateStatus']);

// ==========================
// AI Item Matching
// ==========================
Route::post('/ai-match', [AIMatchController::class, 'compare']);
