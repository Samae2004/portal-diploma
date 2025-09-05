@extends('pages.teacher.layout')

@section('content')

<div class="container-fluid pt-4">

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="mb-3">Edit Project File</h4>

            <!-- Show Project Name -->
            <p><strong>Project:</strong> {{ $project->name }}</p>

            <!-- Form to edit file or link -->
            <form action="{{ route('project-files.update', $file->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Replace File (Optional)</label>
                    <input type="file" name="file" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Update Link (Optional)</label>
                    <input type="url" name="link" class="form-control"
                           value="{{ Str::startsWith($file->file_path, 'http') || Str::startsWith($file->file_path, 'https') ? $file->file_path : '' }}">
                    <small class="text-muted">If this is a file, leave blank. Only fill this for URLs.</small>
                </div>

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('projects.show', [
                    'teacherSubject' => $file->project->teacher_subject_id,
                    'project' => $file->project->id
                ]) }}" class="btn btn-secondary">Cancel</a>

            <!-- Show current file or link -->
            <div class="mt-3">
                <strong>Current File/Link:</strong>
                <a href="{{ Str::startsWith($file->file_path, 'http') || Str::startsWith($file->file_path, 'https') ? $file->file_path : asset('storage/' . $file->file_path) }}" 
                   target="_blank" class="btn btn-sm btn-primary">
                    {{ Str::startsWith($file->file_path, 'http') || Str::startsWith($file->file_path, 'https') ? 'Visit' : 'Download' }}
                </a>
            </div>
        </div>
    </div>

</div>



@endsection
