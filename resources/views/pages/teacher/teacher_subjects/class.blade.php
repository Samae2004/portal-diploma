@extends('pages.teacher.layout')

<!-- AL's Classroom Page -->

@section('content')

<div class="container-fluid pt-4">

    <!-- Classroom Header -->
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-1">{{ $classroom->subject->name }}</h3>
                <div class="text-muted">
                    <span><strong>Code:</strong> {{ $classroom->subject->code }}</span>
                    <!-- <span><strong>Section:</strong> {{ $classroom->section }}</span> -->
                    <!-- <span><strong>School Year:</strong> {{ $classroom->school_year }}</span> -->
                    <span><strong>Section:</strong>No Feature Yet</span>
                    <span><strong>School Year:</strong>No Feature Yet</span>

                </div>
            </div>
            <div class="d-flex gap-2">
                <span><strong>Teacher Name:</strong>{{ $classroom->teacher->name }}</span>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left column -->
        <div class="col-lg-8">
            <!-- Announcements -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">News (No Functions Yet)</h5>
                        <a href="#" class="btn btn-sm btn-info">+ News</a>
                    </div>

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
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Projects</h5>
                        <!-- <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#createProjectModal">
                            + Project
                        </button> -->
                    </div>    

                    <ul class="list-group">
                        @forelse ($classroom->projects as $project)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $project->name }}</strong>
                                    <div class="small text-muted">{{ $project->description ?? 'No description' }}</div>
                                </div>
                                <a href="{{ route('projects.show', ['teacherSubject' => $classroom->id, 'project' => $project->id]) }}" class="btn btn-sm btn-outline-primary">View</a>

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
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Assignments (No Functions Yet)</h5>
                        <a href="#" class="btn btn-sm btn-primary">+ Assignment</a>
                    </div>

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
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Materials (No Functions Yet)</h5>
                        <a href="#" class="btn btn-sm btn-success">+ Material</a>
                    </div>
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
                    <h5 class="mb-3">Students (No Functions Yet)</h5>
                    <span class="badge">2 / 10 joined</span>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            John Doe
                            <span class="badge bg-primary">2025001</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Jane Smith
                            <span class="badge bg-primary">2025002</span>
                        </li>
                        <li class="list-group-item text-muted">More students will appear here...</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>

                    <!-- Create Project Modal -->
                    <!-- <div class="modal fade" id="createProjectModal" tabindex="-1" aria-labelledby="createProjectModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <form action="{{ route('projects.store', $classroom->id) }}" method="POST" enctype="multipart/form-data">

                            @csrf
                            <div class="modal-header">
                            <h5 class="modal-title" id="createProjectModalLabel">Create New Project</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Project Name</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="description" rows="3"></textarea>
                                </div> -->
                                
                                <!-- File Upload -->
                                <!-- <div class="mb-3">
                                    <label for="projectFiles" class="form-label">Upload Files (Optional)</label>
                                    <input type="file" class="form-control" id="projectFiles" name="files[]" multiple>
                                </div> -->

                                <!-- External Links -->
                                <!-- <div class="mb-3">
                                    <label for="projectLinks" class="form-label">External Links (Optional)</label>
                                    <textarea class="form-control" id="projectLinks" name="links" rows="2" placeholder="Separate multiple links with commas"></textarea>
                                </div>
                            </div>

                            <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Create Project</button>
                            </div>
                        </form>
                        </div>
                    </div>
                    </div> -->
                    <!-- Create Assignment Modal end-->



@endsection