<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VideoCallController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Generic dashboard redirect based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    return match($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'doctor' => redirect()->route('doctor.dashboard'),
        default => redirect()->route('family.dashboard'),
    };
})->middleware(['auth'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function() { return redirect()->route('admin.dashboard'); });
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');

    // Patient Management
    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
    Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
    Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
    Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
    Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])->name('patients.delete');

    // Visit Requests
    Route::get('/visits', [AdminController::class, 'visitRequests'])->name('visits');
    Route::post('/visits/{visitRequest}/approve', [AdminController::class, 'approveVisit'])->name('visits.approve');
    Route::post('/visits/{visitRequest}/reject', [AdminController::class, 'rejectVisit'])->name('visits.reject');
});

// Doctor Routes
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/', function() { return redirect()->route('doctor.dashboard'); });
    Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('dashboard');
    Route::get('/patients', [DoctorController::class, 'patients'])->name('patients');
    Route::get('/visits', [DoctorController::class, 'visitRequests'])->name('visits');
    Route::post('/visits/{visitRequest}/approve', [DoctorController::class, 'approveVisit'])->name('visits.approve');
    Route::post('/visits/{visitRequest}/reject', [DoctorController::class, 'rejectVisit'])->name('visits.reject');
});

// Family Routes
Route::middleware(['auth', 'role:family'])->prefix('family')->name('family.')->group(function () {
    Route::get('/', function() { return redirect()->route('family.dashboard'); });
    Route::get('/dashboard', [FamilyController::class, 'dashboard'])->name('dashboard');
    Route::get('/patients', [FamilyController::class, 'patients'])->name('patients');
    Route::get('/request-visit', [FamilyController::class, 'requestVisit'])->name('request-visit');
    Route::post('/request-visit', [FamilyController::class, 'storeVisitRequest'])->name('store-visit');
    Route::get('/my-visits', [FamilyController::class, 'myVisits'])->name('visits');
});

// Video Call (accessible by authenticated users with proper room access)
Route::middleware(['auth'])->group(function () {
    Route::get('/video/{roomName}', [VideoCallController::class, 'join'])->name('video.join');
    Route::post('/video/{room}/end', [VideoCallController::class, 'endCall'])->name('video.end');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
