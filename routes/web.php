<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TeacherSubjectsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// // Root → login
// Route::get('/', function () {
//     return redirect()->route('login');
// });

    Route::get('/', function () {
        return view('welcome'); // resources/views/welcome.blade.php
    })->name('welcome');


// AL's Teacher Routes - CONSOLIDATED AND FIXED
Route::middleware(['auth', 'role:teacher'])->group(function () {
    // Teacher Dashboard
    Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher');
    
    // Classroom Routes - All in one group, no duplicates
    Route::get('/classroom', [TeacherSubjectsController::class, 'index'])
         ->name('teacher.teacher_subjects.index');
    
    Route::get('/classroom/create', [TeacherSubjectsController::class, 'create'])
         ->name('teacher.create.classroom');
    
    Route::post('/classroom', [TeacherSubjectsController::class, 'store'])
         ->name('teacher.store.classroom');
    
    Route::get('/classroom/{id}', [TeacherSubjectsController::class, 'show'])
         ->name('teacher.show.classroom');
});
// AL's Teacher Routes end.


// AL's Classroom Content Route
Route::get('/classroom/{id}', [TeacherSubjectsController::class, 'show'])
     ->name('teacher.show.classroom')
     ->middleware(['auth', 'role:teacher']);
// AL's Classroom Content Route end.

// Based on role 
// Route::middleware(['auth', 'role:admin'])->group(function () {
    
//     Route::get('/admin', [AdminController::class, 'index'])->name('');
    
//Based on permission
Route::middleware(['auth', 'permission:settings-manage'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.usermanagement.index');

    // User management routes (handled by AdminController)
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::post('/users', [AdminController::class, 'createUser'])->name('users.store');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.destroy');
    
    // If you want a separate users index page
    Route::get('/users', [AdminController::class, 'usersList'])->name('users.index');
    
    // Batch upload route
    Route::post('/users/batch-upload', [AdminController::class, 'batchUpload'])->name('users.batch-upload');
});

// // Teacher-only routes (if needed)
// Route::middleware(['auth', 'role:teacher'])->group(function () {
//     Route::get('/teacher', function () {
//         return view('pages.teacher.dashboard');
//     })->name('teacher.dashboard');
// });

// Student-only routes (if needed)
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student', function () {
        return view('pages.student.dashboard');
    })->name('student.dashboard');
});

// Authenticated user profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard redirect based on role
    Route::get('/dashboard', function () {
        $user = Auth::user();
        
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.usermanagement.index');
        } elseif ($user->hasRole('teacher')) {
            return redirect()->route('teacher');
        } elseif ($user->hasRole('student')) {
            return redirect()->route('student.dashboard');
        }
        
        // Default dashboard for users without roles
        return view('dashboard');
    })->name('dashboard');
});

//Laravel Breeze/Fortify auth routes
require __DIR__ . '/auth.php';