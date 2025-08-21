<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TeacherSubject; // Model for teacher_subjects
use App\Models\Subject; // Model for subjects
use Illuminate\Support\Str;

class TeacherSubjectsController extends Controller
{
    public function index()
    {
        $teacherId = Auth::id();
        $classrooms = TeacherSubject::with('subject')
                        ->where('teacher_id', $teacherId)
                        ->get();

        // Get sidebar data
        $adminController = new AdminController();
        $sidebarData = $adminController->getSidebarData();

        return view('pages.teacher.teacher_subjects.index', compact('classrooms', 'sidebarData'));
    }

    public function create()
    {
        $subjects = Subject::all(); // Get all subjects
        
        // Get sidebar data
        $adminController = new AdminController();
        $sidebarData = $adminController->getSidebarData();
        
        return view('pages.teacher.teacher_subjects.create', compact('subjects', 'sidebarData'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $teacherId = auth()->id();
        $subject = Subject::find($request->subject_id);

        $classroom = TeacherSubject::create([
            'teacher_id' => $teacherId,
            'subject_id' => $subject->id,
        ]);

        return redirect()->route('teacher.teacher_subjects.index')
                         ->with('success', 'Classroom created successfully!');
    }

    public function show($id)
    {
        $classroom = TeacherSubject::with('subject')->findOrFail($id);
        
        // Get sidebar data
        $adminController = new AdminController();
        $sidebarData = $adminController->getSidebarData();
        
        return view('pages.teacher.teacher_subjects.class', compact('classroom', 'sidebarData'));
    }
}