@extends('pages.student.layout')

@section('content')

<div class="container-fluid pt-4">

    <!-- Classroom Header -->
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-1">{{ $classroom->subject->name }}</h3>
                <div class="text-muted">
                    <span><strong>Code:</strong> {{ $classroom->subject->code }}</span>
                    <span><strong>Section:</strong> {{ $classroom->section->name }}</span>
                    <span><strong>School Year:</strong> No Feature Yet</span>
                </div>
            </div>
            <div class="d-flex gap-2">
                <span><strong>Teacher Name:</strong> {{ $classroom->teacher->name }}</span>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left column -->
        <div class="col-lg-8">
            <!-- Announcements -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="mb-3">News</h5>
                    <ul class="list-group">
                        <li class="list-group-item">
                            <strong>Welcome to the class!</strong>
                            <div class="small text-muted">Posted on Aug 31, 2025</div>
                            <div class="mt-1">Please check the materials section for your first lesson.</div>
                        </li>
                        <li class="list-group-item text-muted">No more announcements.</li>
                    </ul>
                </div>
            </div>

            <!-- Projects -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Projects</h5>
                    <ul class="list-group">
                        @forelse ($classroom->projects as $project)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $project->name }}</strong>
                                    <div class="small text-muted">{{ $project->description ?? 'No description' }}</div>
                                </div>
                                <a href="{{ route('student.project.show', $project->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">No projects yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <!-- Assignments -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Assignments</h5>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Assignment 1: Algebra Basics</strong>
                                <div class="small text-muted">Due: Sept 5, 2025</div>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-primary">View</a>
                        </li>
                        <li class="list-group-item text-muted">No more assignments.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right column -->
        <div class="col-lg-4">
            <!-- Materials -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Materials</h5>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            📄 Lesson 1: Introduction to Algebra
                            <a href="#" class="btn btn-sm btn-outline-secondary">Open</a>
                        </li>
                        <li class="list-group-item text-muted">No more materials.</li>
                    </ul>
                </div>
            </div>

            <!-- Students -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3">Students</h5>
                    <span class="badge">Overall Student Count: {{ $classroom->section->students->count() }}</span>
                    <ul class="list-group">
                        @forelse($classroom->section->students as $student)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $student->full_name }}
                                <span class="badge bg-primary">{{ $student->student_number ?? '' }}</span>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">No students in this section yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection