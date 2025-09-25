<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\AnnouncementsController;
use App\Http\Controllers\FormsController;
use App\Http\Controllers\StudentManageController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\UsersmanageController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TeacherSubjectsController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\ProjectFilesController;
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
        return redirect()->route('pages.admin.dashboard');
    } elseif ($user->hasRole('teacher')) {
        return redirect()->route('teacher');
    } elseif ($user->hasRole('student')) {
        return redirect()->route('pages.student.dashboard.index');
    }
    
    return redirect()->route('welcome'); // fallback
})->middleware('auth')->name('dashboard');





// Admin Route
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('pages.admin.dashboard');
    
});
 Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('pages.admin.dashboard');



//Events Route
Route::middleware(['auth'])->prefix('admin')->name('pages.admin.')->group(function () {

    // Direct events route - accessible as 'pages.admin.events'
    Route::get('/events', [EventsController::class, 'index'])->middleware('can:events-manage')->name('events');
    
    // Events group with additional API routes
    Route::prefix('events')->name('events.')->group(function () {
        // API Routes for AJAX calls
        Route::get('/data', [EventsController::class, 'getData'])->name('data');
        Route::post('/store', [EventsController::class, 'store'])->name('store');
        Route::put('/update/{id}', [EventsController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [EventsController::class, 'destroy'])->name('delete');
        
        // Additional API routes
        Route::get('/upcoming', [EventsController::class, 'upcoming'])->name('upcoming');
        Route::get('/today', [EventsController::class, 'today'])->name('today');
        Route::get('/search', [EventsController::class, 'search'])->name('search');
        Route::get('/month/{year}/{month}', [EventsController::class, 'getMonthData'])->name('month.data');
        Route::get('/statistics', [EventsController::class, 'getStatistics'])->name('statistics');
    });
    
});


// Announcements Route - Use permission instead of role
Route::middleware(['auth'])->prefix('admin')->name('pages.admin.')->group(function () {

    // Direct announcements route - accessible as 'admin.announcements'
    Route::get('/announcements', [AnnouncementsController::class, 'index'])->middleware('can:announcements-manage')->name('announcements');
    
    // Announcements group with additional API routes
    Route::prefix('announcements')->name('announcements.')->group(function () {
        // API Routes for AJAX calls
        Route::get('/data', [AnnouncementsController::class, 'getData'])->name('data');
        Route::post('/store', [AnnouncementsController::class, 'store'])->name('store');
        Route::put('/update/{id}', [AnnouncementsController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [AnnouncementsController::class, 'destroy'])->name('delete');
        
        // Additional API routes
        Route::get('/upcoming', [AnnouncementsController::class, 'upcoming'])->name('upcoming');
        Route::get('/today', [AnnouncementsController::class, 'today'])->name('today');
        Route::get('/search', [AnnouncementsController::class, 'search'])->name('search');
        Route::get('/month/{year}/{month}', [AnnouncementsController::class, 'getMonthData'])->name('month.data');
        Route::get('/statistics', [AnnouncementsController::class, 'getStatistics'])->name('statistics');
    });
    
});



// Forms Route - Use permission instead of role
// Forms Route - Use permission instead of role
// Forms Route - Use permission instead of role
Route::middleware(['auth'])->prefix('admin')->name('pages.admin.')->group(function () {
    // Route::get('/forms', [FormsController::class, 'index'])->middleware('can:forms-manage')->name('forms');

    
    
});




Route::get('/forms', [FormsController::class, 'index'])->name('pages.admin.forms');
Route::post('/forms', [FormsController::class, 'store'])->name('pages.admin.forms.store');
Route::put('/forms/{form}/update', [FormsController::class, 'update'])->name('pages.admin.forms.update');
Route::delete('/forms/{form}', [FormsController::class, 'destroy'])->name('pages.admin.forms.destroy');
Route::get('/forms/{form}/download', [FormsController::class, 'download'])->name('pages.admin.forms.download');
Route::get('/forms/convert/{filename}', [FormsController::class, 'convertToPdf'])->name('forms.convert');
Route::get('/forms/preview/{pdfFilename}', [FormsController::class, 'preview'])->name('forms.preview');






    
    





//Eliza mae Subject-manage area modified not done.




    

// Project Management Routes - Compatible with Created Controllers


// Project Management Routes - Compatible with Created Controllers
Route::middleware(['auth'])->prefix('admin')->name('pages.admin.')->group(function () {
    
    // Projects Routes
    Route::prefix('projects')->name('projects.')->group(function () {
        
        // All Projects - Main listing page
        Route::get('/', [ProjectsController::class, 'index'])
            ->middleware('can:projects-manage,projects-view-all')
            ->name('index');
        
        // Create Project
        Route::get('/create', [ProjectsController::class, 'create'])
            ->middleware('can:projects-manage')
            ->name('create');
        
        // Store Project
        Route::post('/', [ProjectsController::class, 'store'])
            ->middleware('can:projects-manage')
            ->name('store');
        
        // Pending Approvals - Special page for projects awaiting approval
        Route::get('/pending-approval', [ProjectsController::class, 'pendingApproval'])
            ->middleware('can:projects-approve')
            ->name('pending-approval');
        
        // Grading - Special page for grading projects
        Route::get('/grading', [ProjectsController::class, 'grading'])
            ->middleware('can:projects-grade')
            ->name('grading');
        
        // Project Files - Main project files page (matches sidebar route)
        Route::get('/project-files', [ProjectFilesController::class, 'index'])
            ->middleware('can:project-files-manage,project-files-view-all')
            ->name('project-files');
        
        // Alternative route name for backward compatibility
        Route::get('/files', [ProjectFilesController::class, 'index'])
            ->middleware('can:project-files-manage,project-files-view-all')
            ->name('files.index');
        
        // Show specific project
        Route::get('/{id}', [ProjectsController::class, 'show'])
            ->middleware('can:projects-manage,projects-view-all')
            ->name('show');
        
        // Edit Project
        Route::get('/{id}/edit', [ProjectsController::class, 'edit'])
            ->middleware('can:projects-manage')
            ->name('edit');
        
        // Update Project
        Route::put('/{id}', [ProjectsController::class, 'update'])
            ->middleware('can:projects-manage')
            ->name('update');
        
        // Delete Project
        Route::delete('/{id}', [ProjectsController::class, 'destroy'])
            ->middleware('can:projects-manage')
            ->name('destroy');
        
        // Approve Project
        Route::post('/{id}/approve', [ProjectsController::class, 'approve'])
            ->middleware('can:projects-approve')
            ->name('approve');
        
        // Reject Project
        Route::post('/{id}/reject', [ProjectsController::class, 'reject'])
            ->middleware('can:projects-approve')
            ->name('reject');
        
        // Grade Project
        Route::post('/{id}/grade', [ProjectsController::class, 'grade'])
            ->middleware('can:projects-grade')
            ->name('grade');
        
        // Team Management
        Route::post('/{id}/team/add', [ProjectsController::class, 'addTeamMember'])
            ->middleware('can:projects-manage')
            ->name('team.add');
        
        Route::delete('/{id}/team/{userId}/remove', [ProjectsController::class, 'removeTeamMember'])
            ->middleware('can:projects-manage')
            ->name('team.remove');
        
        // Progress Updates
        Route::post('/{id}/progress', [ProjectsController::class, 'updateProgress'])
            ->middleware('can:projects-manage')
            ->name('progress.update');
        
        // Project Status Updates
        Route::post('/{id}/status', [ProjectsController::class, 'updateStatus'])
            ->middleware('can:projects-manage,projects-approve')
            ->name('status.update');
        
        // AJAX/API Routes for projects
        Route::get('/data/list', [ProjectsController::class, 'getData'])
            ->middleware('can:projects-manage,projects-view-all')
            ->name('data');
        
        Route::get('/search/results', [ProjectsController::class, 'search'])
            ->middleware('can:projects-manage,projects-view-all')
            ->name('search');
        
        Route::get('/statistics/dashboard', [ProjectsController::class, 'getStatistics'])
            ->middleware('can:projects-manage,projects-view-all')
            ->name('statistics');
        
        // Project Files within Projects (alternative route structure)
        Route::get('/{projectId}/files', [ProjectFilesController::class, 'getByProject'])
            ->middleware('can:project-files-manage,project-files-view-all')
            ->name('files');
        
    });
    



    // Project Files Routes (separate from projects for cleaner organization)
    Route::prefix('project-files')->name('project-files.')->group(function () {
        
        // All Project Files - accessible to users who can manage or view all project files
        Route::get('/', [ProjectFilesController::class, 'index'])
            ->middleware('can:project-files-manage,project-files-view-all')
            ->name('index');
        
        // Show specific file
        Route::get('/{id}', [ProjectFilesController::class, 'show'])
            ->middleware('can:project-files-manage,project-files-view-all')
            ->name('show');
        
        // Upload file
        Route::post('/upload', [ProjectFilesController::class, 'upload'])
            ->middleware('can:project-files-manage')
            ->name('upload');
        
        // Download file
        Route::get('/{id}/download', [ProjectFilesController::class, 'download'])
            ->middleware('can:project-files-manage,project-files-view-all')
            ->name('download');
        
        // Delete file
        Route::delete('/{id}/delete', [ProjectFilesController::class, 'destroy'])
            ->middleware('can:project-files-manage')
            ->name('delete');
        
        // Get files by project
        Route::get('/project/{projectId}', [ProjectFilesController::class, 'getByProject'])
            ->middleware('can:project-files-manage,project-files-view-all')
            ->name('by-project');
        
        // API Routes for AJAX calls
        Route::get('/data/list', [ProjectFilesController::class, 'getData'])
            ->middleware('can:project-files-manage,project-files-view-all')
            ->name('data');
        
        Route::get('/search/results', [ProjectFilesController::class, 'search'])
            ->middleware('can:project-files-manage,project-files-view-all')
            ->name('search');
        
        Route::get('/types/list', [ProjectFilesController::class, 'getFileTypes'])
            ->middleware('can:project-files-manage,project-files-view-all')
            ->name('types');
    });

});



// Teacher specific routes
Route::middleware(['auth'])->prefix('teacher')->name('teacher.')->group(function () {
    
    // Teacher can view projects they're assigned to or created
    Route::get('/projects', [ProjectsController::class, 'teacherProjects'])
        ->middleware('can:projects-manage,projects-view-all')
        ->name('projects');
    
    // Teacher grading interface
    Route::get('/grading', [ProjectsController::class, 'teacherGrading'])
        ->middleware('can:projects-grade')
        ->name('grading');
        
});






// Student specific routes
Route::middleware(['auth'])->prefix('student')->name('student.')->group(function () {
    
    // Student can view their own projects
    Route::get('/projects', [ProjectsController::class, 'studentProjects'])
        ->name('projects');
    
    // Student can view project files they have access to
    Route::get('/project-files', [ProjectFilesController::class, 'studentFiles'])
        ->name('project-files');
        
});








Route::middleware(['auth'])->prefix('admin')->name('pages.admin.')->group(function () {
    Route::prefix('projects')->name('projects.')->group(function () {
        // Add this specific route for your sidebar
        Route::get('/project-files', [ProjectFilesController::class, 'index'])
            ->middleware('can:project-files-manage,project-files-view-all')
            ->name('project-files');
    });
});








// User Management Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('pages.admin.')->group(function () {
    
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






// Student-Manage
Route::middleware(['auth', 'permission:students-manage'])->group(function () {
    
    // Main resource routes for students with admin prefix
    Route::prefix('admin')->group(function () {
        Route::resource('student-manage', App\Http\Controllers\StudentManageController::class)->names([
            'index' => 'student-manage.index',
            'create' => 'student-manage.create', 
            'store' => 'student-manage.store',
            'show' => 'student-manage.show',
            'edit' => 'student-manage.edit',
            'update' => 'student-manage.update',
            'destroy' => 'student-manage.destroy'
        ]);

        // Additional AJAX endpoints for students
        Route::prefix('student-manage')->name('student-manage.')->group(function () {
            
            // Get students by section (AJAX) - matches getBySection method
            Route::get('section/{section_id}/students', [App\Http\Controllers\StudentManageController::class, 'getBySection'])
                ->name('by-section');
            
            // Bulk actions (AJAX) - matches bulkAction method
            Route::post('bulk-action', [App\Http\Controllers\StudentManageController::class, 'bulkAction'])
                ->name('bulk-action');
        });
    });
});


// AL's Show Announcements on Teacher Dashboard
Route::get('/teacher', function () {
    $teacher = auth()->user();
    // safe defaults — avoid referencing models that may not exist
    $totalClassrooms = 0;
    $totalSubjects = 0;
    $classrooms = collect();
    $recentClassrooms = collect();
    $announcements = collect();

    if (class_exists(\App\Models\Announcement::class) && class_exists(\App\Models\Event::class) && class_exists(\App\Models\TeacherSubject::class) && class_exists(\App\Models\Subject::class)) {
        try {
            $announcements = \App\Models\Announcement::latest()->get();
            $events = \App\Models\Event::latest()->get();
            $classrooms = \App\Models\TeacherSubject::where('teacher_id', $teacher->id)->get();
            $totalClassrooms = $classrooms->count();
            $recentClassrooms = \App\Models\TeacherSubject::where('teacher_id', $teacher->id)
                ->latest('created_at')->take(5)->get();
            $totalSubjects = \App\Models\Subject::count();
        } catch (\Throwable $e) {
            $announcements = collect();
            $events = collect();
            $classrooms = collect();
            $recentClassrooms = collect();
            $totalClassrooms = 0;
            $totalSubjects = 0;
        }
    }

    return view('pages.teacher.dashboard.index', compact(
        'teacher',
        'totalClassrooms',
        'totalSubjects',
        'classrooms',
        'recentClassrooms',
        'announcements',
        'events'
    ));
})->middleware(['auth', 'role:teacher'])->name('teacher');




// AL's Teacher Routes - CONSOLIDATED AND FIXED
Route::middleware(['auth', 'role:teacher'])->group(function () {
    
    // Teacher Dashboard
    // Route::get('/teacher', [TeacherController::class, 'index'])->name('teacher');
    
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
// Route::prefix('teacher-subjects/{teacherSubject}')->group(function () {
//     // Route::get('/projects', [ProjectsController::class, 'index'])->name('projects.index');
//     // Route::post('/projects', [ProjectsController::class, 'store'])->name('projects.store');
// });

// Route::get('/teacher-subjects/{teacherSubject}/projects/{project}', [ProjectsController::class, 'show'])
//     ->name('projects.show');

Route::get('teacher-subjects/{teacherSubject}', [TeacherSubjectsController::class, 'show'])
    ->name('teacher-subjects.show');




Route::prefix('project-files')->group(function() {
    Route::get('{file}/edit', [ProjectFileController::class, 'edit'])->name('project-files.edit');
    Route::put('{file}', [ProjectFileController::class, 'update'])->name('project-files.update');
});

Route::resource('projects', ProjectsController::class);


// AL's Teacher Project Routes end.





// Student-only routes (if needed) 
Route::middleware(['auth', 'role:student'])->group(function () {
<<<<<<< HEAD
    Route::get('/student', function () {
        return view('pages.student.dashboard.index');
    })->name('pages.student.dashboard.index');


    // For viewing classroom


Route::get('/student/dashboard', [StudentsController::class, 'dashboard'])
    ->name('student.dashboard');
=======
    // Route::get('/student', function () {
    //     return view('pages.student.dashboard.index');
    // })->name('pages.student.dashboard.index');
    Route::get('/student', [StudentsController::class, 'index'])->name('pages.student.dashboard.index');
>>>>>>> e0a3d2407be5a914d4169783430b580ff5eb5c3c

});


Route::get('/student', function () {
    $student = auth()->user();
    // safe defaults
    $totalClassrooms   = 0;
    $totalSubjects     = 0;
    $classrooms        = collect();
    $recentClassrooms  = collect();
    $announcements     = collect();
    $events            = collect();

    // Fetch announcements safely
    if (class_exists(\App\Models\Announcement::class)) {
        try {
            $announcements = \App\Models\Announcement::latest()->take(5)->get();
        } catch (\Throwable $e) {
            $announcements = collect();
        }
    }

    // Fetch events safely
    if (class_exists(\App\Models\Event::class)) {
        try {
            $events = \App\Models\Event::latest()->take(5)->get();
        } catch (\Throwable $e) {
            $events = collect();
        }
          

    }

    return view('pages.student.dashboard.index', compact(
        'student',
        'totalClassrooms',
        'totalSubjects',
        'classrooms',
        'recentClassrooms',
        'announcements',
        'events'
    ));
})->middleware(['auth', 'role:student'])->name('pages.student.dashboard.index');

// Student joins a teacherSubject classroom
// Route::post('/student/join/{teacherSubject}', [StudentsController::class, 'joinClass'])
//      ->name('student.joinClass');



     





// Authenticated user profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

  
  


});

//Laravel Breeze/Fortify auth routes
require __DIR__ . '/auth.php';