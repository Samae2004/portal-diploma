<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectFile;
use App\Models\TeacherSubject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Storage;

class ProjectsController extends Controller
{
    /**
     * Display all projects (Admin view)
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            $query = Project::with(['teacherSubject', 'student', 'files']);

            // Permission filtering
            if (!$user->can('projects-view-all') && $user->can('projects-manage')) {
                $query->where('student_id', $user->id);
            }

            // Search
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('description', 'LIKE', "%{$search}%");
                });
            }

            $projects = $query->orderBy('created_at', 'desc')->paginate(15);
            return view('pages.admin.projects.index', compact('projects'));
        } catch (Exception $e) {
            return back()->with('error', 'Error fetching projects: ' . $e->getMessage());
        }
    }

    /**
     * Show the create form (with classroom selection)
     */
    public function create()
{
    try {
        $teachers = User::role('teacher')->get();
        $classrooms = TeacherSubject::all();

        return view('pages.admin.projects.create', compact('teachers', 'classrooms'));
    } catch (Exception $e) {
        return back()->with('error', 'Error loading create form: ' . $e->getMessage());
    }
}


    /**
     * Store new project
     */
    public function store(Request $request, $teacherSubject = null)
{
    // Get teacher_subject_id from route parameter or form data
    $teacherSubjectId = $teacherSubject ?: $request->teacher_subject_id;

    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'teacher_subject_id' => 'sometimes|exists:teacher_subjects,id',
        'student_id' => 'nullable|exists:users,id',
        'files.*' => 'nullable|file|mimes:pdf,doc,docx,pptx,zip,png,jpg,jpeg|max:10240',
    ]);

    try {
        $project = Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'teacher_subject_id' => $teacherSubjectId,
            'student_id' => $request->student_id,
        ]);

        // Save files if uploaded
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('project_files', 'public');
                $project->files()->create(['file_path' => $path]);
            }
        }

        // Redirect to the classroom page instead of returning JSON
        return redirect()
            ->route('teacher-subjects.show', $project->teacher_subject_id)
            ->with('success', 'Project created successfully!');
    } catch (Exception $e) {
        return redirect()->back()->withErrors($e->getMessage());
    }
}


    /**
     * Display projects for a specific classroom
     */
    public function classroomProjects($teacherSubjectId)
    {
        $teacherSubject = TeacherSubject::with('projects.files')->findOrFail($teacherSubjectId);
        return view('pages.teacher.teacher_subjects.project', compact('teacherSubject'));
    }

    /**
     * Show a single project
     */
    public function show($idOrTeacherSubject, $projectId = null)
    {
        if ($projectId) {
            // New route: /teacher/classroom/{teacherSubject}/project/{project}
            $project = Project::with(['teacherSubject', 'student', 'files.uploadedBy'])->findOrFail($projectId);
        } else {
            // Admin route: /admin/projects/{id} or /teacher/projects/{id}
            $project = Project::with(['teacherSubject', 'student', 'files.uploadedBy'])->findOrFail($idOrTeacherSubject);
        }

        $user = Auth::user();
        if (!$user->can('projects-view-all') && $project->student_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        return view('pages.admin.projects.show', compact('project'));
    }

    /**
     * Edit project
     */
    public function edit($id)
    {
        $project = Project::findOrFail($id);
        $teachers = User::role('teacher')->get();
        $students = User::role('student')->get();
        $classrooms = TeacherSubject::all();

        return view('pages.admin.projects.edit', compact('project', 'teachers', 'students', 'classrooms'));
    }

    /**
     * Update project
     */
    public function update(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'teacher_subject_id' => 'required|exists:teacher_subjects,id',
            'student_id' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $project = Project::findOrFail($id);
            $project->update([
                'name' => $request->name,
                'description' => $request->description,
                'teacher_subject_id' => $request->teacher_subject_id,
                'student_id' => $request->student_id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Project updated successfully',
                'data' => $project
            ]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Delete project
     */
    public function destroy($id): JsonResponse
    {
        try {
            $project = Project::findOrFail($id);

            foreach ($project->files as $file) {
                if (Storage::disk('public')->exists($file->file_path)) {
                    Storage::disk('public')->delete($file->file_path);
                }
                $file->delete();
            }

            $project->delete();

            return response()->json(['success' => true, 'message' => 'Project deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Teacher-specific projects
     */
    public function teacherProjects()
    {
        $user = Auth::user();
        $projects = Project::with(['teacherSubject', 'student', 'files'])
            ->where('teacher_subject_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('teacher.projects.index', compact('projects'));
    }

    /**
     * Student-specific projects
     */
    public function studentProjects()
    {
        $user = Auth::user();
        $projects = Project::with(['teacherSubject', 'files'])
            ->where('student_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('pages.student.projects.index', compact('projects'));
    }
}
