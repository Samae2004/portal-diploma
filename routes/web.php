<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\AnnouncementsController;
use App\Http\Controllers\FormsController;
use App\Http\Controllers\UsersmanageController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TeacherSubjectsController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectFileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome'); 
    // resources/views/welcome.blade.php
})->name('welcome');


//Login base on role 
Route::get('/dashboard', function () {
    $user = Auth::user();
    
    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->hasRole('teacher')) {
        return redirect()->route('teacher');
    } elseif ($user->hasRole('student')) {
        return redirect()->route('student.dashboard');
    }
    
    return redirect()->route('welcome'); // fallback
})->middleware('auth')->name('dashboard');





// Admin Route
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
});



// Events Route - Use permission instead of role
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/events', [EventsController::class, 'index'])->middleware('can:events-manage')->name('events');
});

// Announcements Route - Use permission instead of role
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/announcements', [AnnouncementsController::class, 'index'])->middleware('can:announcements-manage')->name('announcements');
});

// Forms Route - Use permission instead of role
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/forms', [FormsController::class, 'index'])->middleware('can:forms-manage')->name('forms');
});







// User Management Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Main users management page
    Route::get('/users-manage', [UsersmanageController::class, 'usersManage'])->name('usersmanage');
    
    // User CRUD operations
    Route::get('/users/{id}/edit', [UsersmanageController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}', [UsersmanageController::class, 'updateUser'])->name('users.update');
    Route::post('/users', [UsersmanageController::class, 'createUser'])->name('users.store');
    Route::delete('/users/{id}', [UsersmanageController::class, 'deleteUser'])->name('users.destroy');
    
    // Batch upload
    Route::post('/users/batch-upload', [UsersmanageController::class, 'batchUpload'])->name('users.batch-upload');
    
    // Modal routes
    Route::get('/users/create-modal', [UsersmanageController::class, 'createUserModal'])->name('users.create-modal');
});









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


// AL's Teacher Project Routes
Route::prefix('teacher-subjects/{teacherSubject}')->group(function () {
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
});

Route::get('/teacher-subjects/{teacherSubject}/projects/{project}', [ProjectController::class, 'show'])
    ->name('projects.show');
// AL's Teacher Project Routes end.


Route::prefix('project-files')->group(function() {
    Route::get('{file}/edit', [ProjectFileController::class, 'edit'])->name('project-files.edit');
    Route::put('{file}', [ProjectFileController::class, 'update'])->name('project-files.update');
});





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

  
  


});

//Laravel Breeze/Fortify auth routes
require __DIR__ . '/auth.php';