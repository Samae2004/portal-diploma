<?php

namespace App\Http\Controllers;

use App\Models\ProjectFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Http\Controllers\FormsController;

class ProjectFileController extends Controller
{
    // Show the edit form
    public function edit(ProjectFile $file)
{
    $project = $file->project; // assuming you have a relation in ProjectFile model: project()

    return view('pages.teacher.teacher_subjects.project_files.edit', compact('file', 'project'));
}


    // Update the file or link
    public function update(Request $request, ProjectFile $file)
    {
        $request->validate([
            'file' => 'nullable|file|mimes:pdf,doc,docx,pptx,zip,png,jpg,jpeg|max:10240',
            'link' => 'nullable|url',
        ]);

        // If new file uploaded, replace old file
        if ($request->hasFile('file')) {
            // Delete old file if exists and is local
            if (!Str::startsWith($file->file_path, 'http') && !Str::startsWith($file->file_path, 'https')) {
                Storage::disk('public')->delete($file->file_path);
            }

            $path = $request->file('file')->store('project_files', 'public');
            $file->update(['file_path' => $path]);
        }

        // If link provided, update the file_path
        if ($request->link) {
            $file->update(['file_path' => $request->link]);
        }

        // Redirect back to the project page (project index)
    return redirect()->route('projects.show', [
        'teacherSubject' => $file->project->teacher_subject_id,
        'project' => $file->project->id
    ])->with('success', 'Project file updated successfully!');
    }
}
