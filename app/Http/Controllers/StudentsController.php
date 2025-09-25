<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index(Request $request )
    // {
    //     //  $sidebarData = $this->getSidebarData();
        
    //     // Return dashboard view with all data
    //     return view('pages.student.dashboard.index');
        
    // }

    public function index(Request $request)
{
    $user = auth()->user();
    $student = $user->student; // Assuming User has a student relationship
    
    if (!$student) {
        // Handle case where user is not a student
        return view('pages.student.dashboard.index', ['classrooms' => collect()]);
    }
    
    // Get the student's section
    $section = $student->section;
    
    if (!$section) {
        return view('pages.student.dashboard.index', ['classrooms' => collect()]);
    }
    
    // Get all TeacherSubjects (classrooms) for the student's section
    $classrooms = \App\Models\TeacherSubject::where('section_id', $section->id)
        ->with(['subject', 'teacher'])
        ->get();
    
    return view('pages.student.dashboard.index', compact('classrooms'));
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
