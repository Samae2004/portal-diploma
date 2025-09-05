<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TeacherSubject; // Model for teacher_subjects
use App\Models\Subject; // Model for subjects
use App\Models\Section; // Model for Sections
use Illuminate\Support\Str;

/**
 * @method \Illuminate\Routing\Controller middleware($middleware, array $options = [])
 */
class TeacherSubjectsController extends Controller
{
    /**
     * Display a listing of teacher's classrooms
     * Route: GET /classroom
     * Name: teacher.teacher_subjects.index
     */

    
    public function index()
    {
        $teacherId = Auth::id();
        $classrooms = TeacherSubject::with('subject')
                        ->where('teacher_id', $teacherId)
                        ->get();
                        
        return view('pages.teacher.teacher_subjects.index', compact('classrooms'));
    }

    /**
     * Show the form for creating a new classroom
     * Route: GET /classroom/create  
     * Name: teacher.create.classroom
     */
    public function create()
    {
        $subjects = Subject::all(); // Get all subjects
        $sections = Section::withCount('students')->get();
    
        return view('pages.teacher.teacher_subjects.create', compact('subjects','sections'));
    }

    /**
     * Store a newly created classroom in storage
     * Route: POST /classroom
     * Name: teacher.store.classroom
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
             'section_ids' => 'required|array|min:1',
                'section_ids.*' => 'exists:sections,id',
        ], [
            'subject_id.required' => 'Please select a subject for the classroom.',
            'subject_id.exists' => 'The selected subject is invalid.',
        ]);

        $teacherId = Auth::id();
        $subjectId = $request->subject_id;

        // Check if teacher already has a classroom for this subject
        $existingClassroom = TeacherSubject::where('teacher_id', $teacherId)
                                         ->where('subject_id', $subjectId)
                                         ->first();

        if ($existingClassroom) {
            return redirect()->back()
                           ->withInput()
                           ->withErrors(['subject_id' => 'You already have a classroom for this subject.']);
        }

        $subject = Subject::find($subjectId);

        try {
            $classroom = TeacherSubject::create([
                'teacher_id' => $teacherId,
                'subject_id' => $subject->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('teacher.teacher_subjects.index')
                           ->with('success', "Classroom for {$subject->name} created successfully! You can now start managing your class.");

        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->withErrors(['error' => 'Failed to create classroom. Please try again.']);
        }
    }

    /**
     * Display the specified classroom
     * Route: GET /classroom/{id}
     * Name: teacher.show.classroom
     */
    public function show($id)
    {
        $teacherId = Auth::id();
        
        // Ensure teacher can only view their own classrooms (with projects -> AL)
        $classroom = TeacherSubject::with(['subject', 'projects'])   
                                  ->where('id', $id)
                                  ->where('teacher_id', $teacherId)
                                  ->firstOrFail();


                                  

        return view('pages.teacher.teacher_subjects.class', compact('classroom'));
    }
    
}