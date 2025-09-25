<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TeacherSubject;

class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
{
    $user = auth()->user();
    $student = $user->student; // Assuming User has a student relationship

    if (!$student) {
        // Handle case where user is not a student
        return view('pages.student.dashboard.index', ['user' => $user, 'classrooms' => collect(), 'announcements' => collect(), 'events' => collect()]);
    }

    // Get the student's section
    $section = $student->section;

    if (!$section) {
        return view('pages.student.dashboard.index', ['user' => $user, 'classrooms' => collect(), 'announcements' => collect(), 'events' => collect()]);
    }

    $readNotifications = auth()->user()->notifications()
    ->where('type', 'App\\Notifications\\ClassroomInvitationNotification')
    ->whereNotNull('read_at')
    ->get();

$readNotificationClassroomIds = $readNotifications->map(function ($notification) {
    return $notification->data['classroom_id'] ?? null;
})->filter()->unique();

$classrooms = TeacherSubject::with(['subject', 'teacher'])
    ->whereIn('id', $readNotificationClassroomIds)
    ->get();

    // Fetch latest announcements and events
    $announcements = \App\Models\Announcement::latest()->get(); // Limit to 5 for dashboard
    $events = \App\Models\Event::latest()->get();
    $notifications = auth()->user()->notifications()->latest()->take(5)->get();


    return view('pages.student.dashboard.index', compact('user', 'classrooms', 'announcements', 'events', 'notifications'));
}


public function showClassroom($id)
{
    $user = auth()->user();
    $student = $user->student;

    if (!$student) {
        abort(403, 'Unauthorized');
    }

    // Get the classroom, but only if it's in the student's section
    $classroom = TeacherSubject::with(['subject', 'teacher', 'section', 'projects'])
        ->where('id', $id)
        ->where('section_id', $student->section_id)
        ->firstOrFail();

    // Mark the invitation notification as read
    $notification = $user->notifications()
        ->where('type', 'App\\Notifications\\ClassroomInvitationNotification')
        ->where('data->classroom_id', $id)
        ->first();

    if ($notification && is_null($notification->read_at)) {
        $notification->markAsRead();
    }

    return view('pages.student.classroom.show', compact('classroom'));
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
