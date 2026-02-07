<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TeacherSubject; // Model for teacher_subjects
use App\Models\Subject; // Model for subjects
use App\Models\User; // Model for users
use App\Models\Announcement; // Model for announcements
use App\Models\Event; // Model for events
use Illuminate\Support\Str;

/**
 * @method \Illuminate\Routing\Controller middleware($middleware, array $options = [])
 */
class TeacherController extends Controller
{
    /**
     * Display the teacher dashboard
     * Route: GET /teacher
     * Name: teacher
     */
    public function index()
    {
        $teacherId = Auth::id();
        $teacher = Auth::user();
        
        // Get teacher's classrooms with subject information
        $classrooms = TeacherSubject::with('subject')
                        ->where('teacher_id', $teacherId)
                        ->get();
        
        // Get some dashboard statistics
        $totalClassrooms = $classrooms->count();
        $totalSubjects = Subject::count();
        
        // You can add more dashboard data here like:
        // - Recent activities
        // - Student count per classroom
        // - Upcoming assignments/deadlines
        // - Announcements

        // Get forms for teachers
        $forms = \App\Models\Form::where('audience', 'teacher')->latest()->get();

        // Get announcements and events for teachers
        $announcements = Announcement::latest()->take(5)->get();
        $events = Event::latest()->take(5)->get();

        $dashboardData = [
            'teacher' => $teacher,
            'classrooms' => $classrooms,
            'totalClassrooms' => $totalClassrooms,
            'totalSubjects' => $totalSubjects,
            'recentClassrooms' => $classrooms->sortByDesc('created_at')->take(3),
            'forms' => $forms,
            'announcements' => $announcements,
            'events' => $events,
        ];
        
        return view('pages.teacher.dashboard.index', $dashboardData);
    }

    /**
     * Display teacher profile
     */
    public function profile()
    {
        $teacher = Auth::user();
        $teacherId = Auth::id();
        
        // Get teacher's classroom count
        $classroomCount = TeacherSubject::where('teacher_id', $teacherId)->count();
        
        return view('pages.teacher.profile', compact('teacher', 'classroomCount'));
    }

    /**
     * Update teacher profile
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:500',
        ]);

        $teacher = Auth::user();
        
        try {
            $teacher->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone ?? $teacher->phone,
                'bio' => $request->bio ?? $teacher->bio,
                'updated_at' => now(),
            ]);

            return redirect()->route('teacher.profile')
                           ->with('success', 'Profile updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->withErrors(['error' => 'Failed to update profile. Please try again.']);
        }
    }

    /**
     * Display teacher settings
     */
    public function settings()
    {
        $teacher = Auth::user();
        return view('pages.teacher.settings', compact('teacher'));
    }

    /**
     * Get dashboard statistics (for AJAX requests)
     */
    public function getDashboardStats()
    {
        $teacherId = Auth::id();
        
        $stats = [
            'totalClassrooms' => TeacherSubject::where('teacher_id', $teacherId)->count(),
            'totalSubjects' => Subject::count(),
            // Add more stats as needed
        ];
        
        return response()->json($stats);
    }

    /**
     * Search classrooms (for AJAX requests)
     */
    public function searchClassrooms(Request $request)
    {
        $teacherId = Auth::id();
        $query = $request->get('query', '');
        
        $classrooms = TeacherSubject::with('subject')
                        ->where('teacher_id', $teacherId)
                        ->whereHas('subject', function($q) use ($query) {
                            $q->where('name', 'like', "%{$query}%")
                              ->orWhere('code', 'like', "%{$query}%");
                        })
                        ->get();
        
        return response()->json($classrooms);
    }
}