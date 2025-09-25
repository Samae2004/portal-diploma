<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request )
    {
        //  $sidebarData = $this->getSidebarData();
        
        // Return dashboard view with all data
        return view('pages.student.dashboard.index');
        
<<<<<<< HEAD
    // }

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

    // Get all TeacherSubjects (classrooms) for the student's section
    $classrooms = \App\Models\TeacherSubject::where('section_id', $section->id)
        ->with(['subject', 'teacher'])
        ->get();

    // Fetch latest announcements and events
    $announcements = \App\Models\Announcement::latest()->take(5)->get(); // Limit to 5 for dashboard
    $events = \App\Models\Event::latest()->take(5)->get();

    return view('pages.student.dashboard.index', compact('user', 'classrooms', 'announcements', 'events'));
}


=======
    }
>>>>>>> b66594ad0834cb7cea3da26ebce32556b6a183c3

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
