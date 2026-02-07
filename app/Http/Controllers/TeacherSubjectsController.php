<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TeacherSubject; // Model for teacher_subjects
use App\Models\Subject; // Model for subjects
use App\Models\Section; // Model for Sections
use Illuminate\Support\Str;
use App\Notifications\ClassroomInvitationNotification;
use Illuminate\Support\Facades\Notification;
use App\Http\Controllers\PushNotificationController;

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
    // Validate input
    $request->validate([
        'subject_id' => 'required|exists:subjects,id',
        'section_id' => 'required|exists:sections,id',
    ], [
        'subject_id.required' => 'Please select a subject for the classroom.',
        'subject_id.exists' => 'The selected subject is invalid.',
        'section_id.required' => 'Please select a section for the classroom.',
        'section_id.exists' => 'The selected section is invalid.',
    ]);

    $teacherId = Auth::id();
    $subjectId = $request->subject_id;
    $sectionId = $request->section_id;

    // Check if teacher already has a classroom for this subject & section
    $existing = TeacherSubject::where('teacher_id', $teacherId)
                              ->where('subject_id', $subjectId)
                              ->where('section_id', $sectionId)
                              ->first();

    if ($existing) {
        return redirect()->back()
                         ->withInput()
                         ->withErrors(['section_id' => 'A classroom for this subject and section already exists.']);
    }

    try {
        $classroom = TeacherSubject::create([
            'teacher_id' => $teacherId,
            'subject_id' => $subjectId,
            'section_id' => $sectionId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Optional: send invite to students in this section
        // $students = Section::find($sectionId)->students;
        // foreach ($students as $student) {
        //     // Send notification or email
        // }

        // Send invitations to students in the section
        $students = $classroom->section->students;
        $pushController = new PushNotificationController();
        foreach ($students as $student) {
            $student->user->notify(new ClassroomInvitationNotification($classroom));
            // Send push notification
            $pushController->sendNotification(
                $student->user->id,
                'New Classroom Invitation',
                "You have been invited to {$classroom->subject->name} in section {$classroom->section->name}."
            );
        }


        return redirect()->route('teacher.teacher_subjects.index')
                         ->with('success', "Classroom for {$classroom->subject->name} in section {$classroom->section->name} created successfully!");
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
        $classroom = TeacherSubject::with(['subject', 'projects', 'section.students'])   
                                  ->where('id', $id)
                                  ->where('teacher_id', $teacherId)
                                  ->firstOrFail();


                                  

        return view('pages.teacher.teacher_subjects.class', compact('classroom'));
    }
    
}