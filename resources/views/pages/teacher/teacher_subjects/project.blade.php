@extends('pages.teacher.layout')

@section('content')

<div class="container-fluid pt-4">

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <!-- Project Name -->
            <h4 class="mb-3">{{ $project->name }}</h4>

            <!-- Project Description -->
            <p class="text-muted">{{ $project->description ?? 'No description provided' }}</p>

                <!-- Project Instructions -->
            <div class="mb-3">
                <h5>Instructions:</h5>
                <ul>
                    <li>Complete the project individually or in groups.</li>
                    <li>Submit your files before the deadline.</li>
                    <li>Ensure your work is clear and well-documented.</li>
                </ul>
            </div>

            <!-- Example Submissions -->
<div class="mb-3">
    <h5>Submission Status: (No Functions Yet)</h5>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Student Name</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>John Doe</td>
                <td><span class="badge">Submitted</span></td>
                <td>
                    <a href="#" class="btn btn-sm btn-primary">View</a>
                </td>
            </tr>
            <tr>
                <td>Jane Smith</td>
                <td><span class="badge">Not Yet Submitted</span></td>
                <td>
                    <a href="#" class="btn btn-sm btn-secondary disabled">View</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="mb-3">
    <h5>Project Files & Links:</h5>
    <ul class="list-group">
        @forelse($project->files as $file)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $file->original_name ?? basename($file->file_path) }}

                <div class="btn-group" role="group">
                    <!-- View Button -->
                    <a href="{{ Str::startsWith($file->file_path, ['http', 'https']) ? $file->file_path : asset('storage/' . $file->file_path) }}" 
                       target="_blank" class="btn btn-sm btn-primary">
                       View
                    </a>

                    <!-- Edit Button -->
                    <a href="{{ route('project-files.edit', $file->id) }}" class="btn btn-sm btn-warning">
                        Edit
                    </a>
                </div>
            </li>
        @empty
            <li class="list-group-item text-muted">No files or links uploaded yet.</li>
        @endforelse
    </ul>
</div>





            <!-- Back Button -->
            <div class="mt-4">
    <a href="{{ route('teacher.show.classroom', $project->teacher_subject_id) }}" class="btn btn-secondary">
        ← Back to Classroom
    </a>
</div>

        </div>
    </div>

</div>


@endsection
