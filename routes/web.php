<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

require __DIR__.'/auth.php';

// Homepage route
Route::get('/homepage', function () {
    return view('pages.homepage.landing');
})->name('homepage');

// Root route - redirect to dashboard (which handles role-based redirects)
Route::get('/', function () {
    return redirect('/dashboard');
});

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

Route::middleware(['auth', 'permission:forms-manage'])->group(function () {
    Route::prefix('admin')->name('pages.admin.')->group(function () {
        Route::get('forms', [App\Http\Controllers\FormsController::class, 'index'])->name('forms');
        Route::post('forms', [App\Http\Controllers\FormsController::class, 'store'])->name('forms.store');
        Route::put('forms/{form}', [App\Http\Controllers\FormsController::class, 'update'])->name('forms.update');
        Route::delete('forms/{form}', [App\Http\Controllers\FormsController::class, 'destroy'])->name('forms.destroy');
        Route::get('forms/{form}/download', [App\Http\Controllers\FormsController::class, 'download'])->name('forms.download');
    });

    // Preview route for office files
    Route::get('forms/preview/{pdfFilename}', [App\Http\Controllers\FormsController::class, 'preview'])->name('forms.preview');
});

// Student forms routes
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('student/forms', [App\Http\Controllers\FormsController::class, 'studentIndex'])->name('student.forms');
});

// Teacher forms routes
Route::middleware(['auth', 'role:teacher'])->group(function () {
    Route::get('teacher/forms', [App\Http\Controllers\FormsController::class, 'teacherIndex'])->name('teacher.forms');
});

Route::middleware('auth')->group(function () {
    // Dashboard redirect based on role and relationships
    Route::get('/dashboard', function () {
        $user = Auth::user();

        // Check for student relationship first (more reliable than role)
        if ($user->student) {
            return redirect()->route('student.dashboard');
        }

        // Then check roles
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.admin');
        } elseif ($user->hasRole('teacher')) {
            return redirect()->route('teacher');
        }

        // Default dashboard for users without roles or relationships
        return view('dashboard');
    })->name('dashboard');

    // Notifications route for AJAX calls
    Route::get('/notifications', [App\Http\Controllers\StudentsController::class, 'getNotifications'])->name('notifications.index');
    Route::get('/notifications/count', [App\Http\Controllers\StudentsController::class, 'getNotificationCount'])->name('notifications.count');

    // Push notification routes
    Route::post('/push/subscribe', [App\Http\Controllers\PushNotificationController::class, 'store'])->name('push.subscribe');

    // Profile routes
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});

// Public template download route (no authentication required)
Route::get('/admin/students/batch-upload/template', [App\Http\Controllers\StudentBatchUploadController::class, 'downloadTemplate'])->name('admin.students.batch-upload.template');

Route::middleware(['auth', 'role:admin'])->group(function () {
    // Main admin dashboard
    Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.admin');
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->name('pages.admin.dashboard');

    // Announcements routes
    Route::get('/admin/announcements', [App\Http\Controllers\AnnouncementsController::class, 'index'])->name('pages.admin.announcements');
    Route::get('/admin/announcements/data', [App\Http\Controllers\AnnouncementsController::class, 'getData'])->name('pages.admin.announcements.data');
    Route::post('/admin/announcements', [App\Http\Controllers\AnnouncementsController::class, 'store'])->name('pages.admin.announcements.store');
    Route::put('/admin/announcements/{id}', [App\Http\Controllers\AnnouncementsController::class, 'update'])->name('pages.admin.announcements.update');
    Route::delete('/admin/announcements/{id}', [App\Http\Controllers\AnnouncementsController::class, 'destroy'])->name('pages.admin.announcements.destroy');
    Route::get('/admin/announcements/upcoming', [App\Http\Controllers\AnnouncementsController::class, 'upcoming'])->name('pages.admin.announcements.upcoming');
    Route::get('/admin/announcements/today', [App\Http\Controllers\AnnouncementsController::class, 'today'])->name('pages.admin.announcements.today');
    Route::get('/admin/announcements/search', [App\Http\Controllers\AnnouncementsController::class, 'search'])->name('pages.admin.announcements.search');
    Route::get('/admin/announcements/month/{year}/{month}', [App\Http\Controllers\AnnouncementsController::class, 'getMonthData'])->name('pages.admin.announcements.month');
    Route::get('/admin/announcements/statistics', [App\Http\Controllers\AnnouncementsController::class, 'getStatistics'])->name('pages.admin.announcements.statistics');

    // Events routes
    Route::get('/admin/events', [App\Http\Controllers\EventsController::class, 'index'])->name('pages.admin.events');
    Route::get('/admin/events/data', [App\Http\Controllers\EventsController::class, 'getData'])->name('pages.admin.events.data');
    Route::post('/admin/events', [App\Http\Controllers\EventsController::class, 'store'])->name('pages.admin.events.store');
    Route::put('/admin/events/{id}', [App\Http\Controllers\EventsController::class, 'update'])->name('pages.admin.events.update');
    Route::delete('/admin/events/{id}', [App\Http\Controllers\EventsController::class, 'destroy'])->name('pages.admin.events.destroy');
    Route::get('/admin/events/upcoming', [App\Http\Controllers\EventsController::class, 'upcoming'])->name('pages.admin.events.upcoming');
    Route::get('/admin/events/today', [App\Http\Controllers\EventsController::class, 'today'])->name('pages.admin.events.today');
    Route::get('/admin/events/search', [App\Http\Controllers\EventsController::class, 'search'])->name('pages.admin.events.search');
    Route::get('/admin/events/month/{year}/{month}', [App\Http\Controllers\EventsController::class, 'getMonthData'])->name('pages.admin.events.month');
    Route::get('/admin/events/statistics', [App\Http\Controllers\EventsController::class, 'getStatistics'])->name('pages.admin.events.statistics');
    Route::get('/admin/announcements/{id}/clicks', [App\Http\Controllers\AdminController::class, 'getAnnouncementClicks'])->name('pages.admin.announcements.clicks');
    Route::get('/admin/events/{id}/clicks', [App\Http\Controllers\AdminController::class, 'getEventClicks'])->name('pages.admin.events.clicks');

    // User management routes
    Route::get('/admin/usersmanage', [App\Http\Controllers\UsersmanageController::class, 'usersManage'])->name('pages.admin.usersmanage');
    Route::post('/admin/users', [App\Http\Controllers\UsersmanageController::class, 'createUser'])->name('pages.admin.users.store');
    Route::put('/admin/users/{id}', [App\Http\Controllers\UsersmanageController::class, 'updateUser'])->name('pages.admin.users.update');
    Route::delete('/admin/users/{id}', [App\Http\Controllers\UsersmanageController::class, 'deleteUser'])->name('pages.admin.users.destroy');
    Route::get('/admin/users/{id}/edit', [App\Http\Controllers\UsersmanageController::class, 'editUser'])->name('pages.admin.users.edit');

    // Batch upload routes
    Route::get('/admin/students/batch-upload', [App\Http\Controllers\StudentBatchUploadController::class, 'index'])->name('admin.students.batch-upload');
    Route::post('/admin/students/batch-upload/upload', [App\Http\Controllers\StudentBatchUploadController::class, 'upload'])->name('admin.students.batch-upload.upload');


});

Route::middleware(['auth', 'role:admin|teacher'])->group(function () {
    // Projects routes
    Route::get('/admin/projects', [App\Http\Controllers\ProjectsController::class, 'index'])->name('pages.admin.projects.index');
    Route::get('/admin/projects/create', [App\Http\Controllers\ProjectsController::class, 'create'])->name('pages.admin.projects.create');
    Route::post('/admin/projects', [App\Http\Controllers\ProjectsController::class, 'store'])->name('pages.admin.projects.store');
    Route::get('/admin/projects/{id}', [App\Http\Controllers\ProjectsController::class, 'show'])->name('pages.admin.projects.show');
    Route::get('/admin/projects/{id}/edit', [App\Http\Controllers\ProjectsController::class, 'edit'])->name('pages.admin.projects.edit');
    Route::put('/admin/projects/{id}', [App\Http\Controllers\ProjectsController::class, 'update'])->name('pages.admin.projects.update');
    Route::delete('/admin/projects/{id}', [App\Http\Controllers\ProjectsController::class, 'destroy'])->name('pages.admin.projects.destroy');

    // Project files routes
    Route::get('/admin/project-files', [App\Http\Controllers\ProjectFilesController::class, 'index'])->name('pages.admin.projects.project-files');
    Route::get('/admin/project-files/{id}/download', [App\Http\Controllers\ProjectFilesController::class, 'download'])->name('pages.admin.project-files.download');
    Route::get('/admin/project-files/{id}', [App\Http\Controllers\ProjectFilesController::class, 'show'])->name('pages.admin.project-files.show');
    Route::get('/admin/project-files/{id}/edit', [App\Http\Controllers\ProjectFilesController::class, 'edit'])->name('project-files.edit');
    Route::put('/admin/project-files/{id}', [App\Http\Controllers\ProjectFilesController::class, 'update'])->name('pages.admin.project-files.update');
    Route::delete('/admin/project-files/{id}', [App\Http\Controllers\ProjectFilesController::class, 'destroy'])->name('pages.admin.project-files.delete');

    // Additional project routes
    Route::get('/admin/projects/pending-approval', [App\Http\Controllers\ProjectsController::class, 'pendingApproval'])->name('pages.admin.projects.pending-approval');
    Route::get('/admin/projects/grading', [App\Http\Controllers\ProjectsController::class, 'grading'])->name('pages.admin.projects.grading');
});

Route::middleware(['auth', 'role:teacher'])->group(function () {
    // Teacher dashboard
    Route::get('/teacher', [App\Http\Controllers\TeacherController::class, 'index'])->name('teacher');

    // Teacher classrooms routes
    Route::get('/classroom', [App\Http\Controllers\TeacherSubjectsController::class, 'index'])->name('teacher.teacher_subjects.index');
    Route::get('/classroom/create', [App\Http\Controllers\TeacherSubjectsController::class, 'create'])->name('teacher.create.classroom');
    Route::post('/classroom', [App\Http\Controllers\TeacherSubjectsController::class, 'store'])->name('teacher.store.classroom');
    Route::get('/classroom/{id}', [App\Http\Controllers\TeacherSubjectsController::class, 'show'])->name('teacher.show.classroom');

    // Teacher projects routes
    Route::get('/teacher/projects', [App\Http\Controllers\ProjectsController::class, 'teacherProjects'])->name('teacher.projects.index');
    Route::post('/teacher/projects/{teacherSubject}', [App\Http\Controllers\ProjectsController::class, 'store'])->name('teacher.projects.store');
    Route::get('/teacher/projects/{id}', [App\Http\Controllers\ProjectsController::class, 'show'])->name('teacher.projects.show');
    Route::get('/teacher/projects/{id}/edit', [App\Http\Controllers\ProjectsController::class, 'edit'])->name('teacher.projects.edit');
    Route::put('/teacher/projects/{id}', [App\Http\Controllers\ProjectsController::class, 'update'])->name('teacher.projects.update');
    Route::delete('/teacher/projects/{id}', [App\Http\Controllers\ProjectsController::class, 'destroy'])->name('teacher.projects.destroy');

    // Teacher classroom project view route
    Route::get('/teacher/classroom/{teacherSubject}/project/{project}', [App\Http\Controllers\ProjectsController::class, 'show'])->name('projects.show');
});

Route::middleware(['auth', 'role:student'])->group(function () {
    // Student dashboard
    Route::get('/student', [App\Http\Controllers\StudentsController::class, 'index'])->name('student.dashboard');

    // Student classroom routes
    Route::get('/student/classroom/{id}', [App\Http\Controllers\StudentsController::class, 'showClassroom'])->name('student.classroom.show');
    Route::post('/student/classroom/{id}/join', [App\Http\Controllers\StudentsController::class, 'joinClassroom'])->name('student.classroom.join');

    // Student project routes
    Route::get('/student/project/{id}', [App\Http\Controllers\StudentsController::class, 'showProject'])->name('student.project.show');
    Route::post('/student/project/{id}/upload', [App\Http\Controllers\StudentsController::class, 'uploadFile'])->name('student.project.upload');
    Route::post('/student/project/{id}/upload/chunk', [App\Http\Controllers\StudentsController::class, 'uploadFileChunk'])->name('student.project.upload.chunk');
    Route::post('/student/project/{id}/upload/finalize', [App\Http\Controllers\StudentsController::class, 'finalizeChunkedUpload'])->name('student.project.upload.finalize');

    // Click tracking route
    Route::post('/student/track-click', [App\Http\Controllers\StudentsController::class, 'trackClick'])->name('student.track.click');

    Route::post('/admin/cleanup-temp-files', [App\Http\Controllers\StudentsController::class, 'cleanupOldTempFiles'])->name('admin.cleanup.temp');
});
