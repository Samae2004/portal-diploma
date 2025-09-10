<?php

// AL's Project Controller

namespace App\Http\Controllers;
use App\Http\Controllers\FormsController;

use App\Models\Project;
use App\Models\TeacherSubject;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Show all projects inside a classroom
    public function index($teacherSubjectId)
    {
        $teacherSubject = TeacherSubject::with('projects')->findOrFail($teacherSubjectId);

        return view('pages.teacher.teacher_subjects.project', compact('teacherSubject'));
    }

    // Store new project
    public function store(Request $request, $teacherSubjectId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'files.*' => 'nullable|file|mimes:pdf,doc,docx,pptx,zip,png,jpg,jpeg|max:10240',
            'links' => 'nullable|string',
        ]);

        $project = Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'teacher_subject_id' => $teacherSubjectId,
        ]);

// Handle uploaded files
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('project_files', 'public');
                $project->files()->create([
                    'file_path' => $path,
                ]);
            }
        }

    // Handle links
        if ($request->links) {
            $links = explode(',', $request->links);
            foreach ($links as $link) {
                $project->files()->create([
                    'file_path' => trim($link),
                ]);
            }
        }

        return redirect()->route('teacher.show.classroom', $teacherSubjectId)
                         ->with('success', 'Project created successfully!');
                         
    }

    public function show($teacherSubjectId, $projectId)
{
    $project = Project::where('teacher_subject_id', $teacherSubjectId)
                      ->findOrFail($projectId);

    return view('pages.teacher.teacher_subjects.project', compact('project'));
}

}
