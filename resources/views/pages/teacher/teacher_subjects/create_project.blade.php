@extends('pages.teacher.layout')

@section('content')
<div class="container-fluid pt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="mb-0">Create New Project</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('teacher.projects.store', $teacherSubject->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Project Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="4">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="files" class="form-label">Upload Files (Optional)</label>
                            <input type="file" class="form-control @error('files.*') is-invalid @enderror"
                                   id="files" name="files[]" multiple
                                   accept=".pdf,.doc,.docx,.pptx,.zip,.png,.jpg,.jpeg">
                            <div class="form-text">
                                Allowed file types: PDF, DOC, DOCX, PPTX, ZIP, PNG, JPG, JPEG. Maximum 50MB per file.
                            </div>
                            @error('files.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('teacher.show.classroom', $teacherSubject->id) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Classroom
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create Project
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
