 @extends('pages.student.layout')

@section('content')
<div class="container-fluid pt-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Project Header -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h2 class="card-title mb-0">{{ $project->name }}</h2>
                        <span class="badge badge-primary">
                            {{ $project->teacherSubject->subject->name }}
                        </span>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Teacher:</strong> {{ $project->teacherSubject->teacher->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Subject:</strong> {{ $project->teacherSubject->subject->code }}</p>
                        </div>
                    </div>

                    <hr>
                    <h6>Description:</h6>
                    <p class="text-muted">{{ $project->description ?? 'No description provided.' }}</p>
                </div>
            </div>

            <!-- File Upload Section -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Upload Project Files</h4>

                    <form id="uploadForm" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="file">Select File (PDF, DOC, DOCX, PPTX, ZIP, PNG, JPG, JPEG - Max 10MB)</label>
                            <input type="file" id="file" name="file" class="form-control-file"
                                   accept=".pdf,.doc,.docx,.pptx,.zip,.png,.jpg,.jpeg" required>
                        </div>

                        <button type="submit" id="uploadBtn" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Upload File
                        </button>
                    </form>

                    <!-- Progress Bar -->
                    <div id="uploadProgress" class="mt-3" style="display: none;">
                        <div class="progress">
                            <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated"
                                 role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                <span id="progressText">0%</span>
                            </div>
                        </div>
                        <small id="progressInfo" class="text-muted mt-1"></small>
                    </div>

                    <div id="uploadStatus" class="mt-3 alert" style="display: none;">
                        <span id="uploadMessage"></span>
                    </div>
                </div>
            </div>

            <!-- Uploaded Files Section -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title mb-4">Uploaded Files</h4>

                    @php
                        $teacherFiles = $project->files->filter(function($file) {
                            return $file->uploadedBy && $file->uploadedBy->hasRole('teacher');
                        });
                        $studentFiles = $project->files->filter(function($file) {
                            return $file->uploadedBy && $file->uploadedBy->hasRole('student');
                        });
                        $adminFiles = $project->files->filter(function($file) {
                            return $file->uploadedBy && $file->uploadedBy->hasRole('admin');
                        });
                        $otherFiles = $project->files->filter(function($file) {
                            return !$file->uploadedBy || (!$file->uploadedBy->hasRole('teacher') && !$file->uploadedBy->hasRole('student') && !$file->uploadedBy->hasRole('admin'));
                        });
                    @endphp

                    <!-- Teacher Files -->
                    @if($teacherFiles->count() > 0)
                        <h5 class="mb-3">
                            <i class="fas fa-chalkboard-teacher text-primary mr-2"></i>
                            Teacher Files
                        </h5>
                        <div class="list-group mb-4">
                            @foreach($teacherFiles as $file)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file text-primary mr-3"></i>
                                        <div>
                                            <h6 class="mb-1">{{ basename($file->file_path) }}</h6>
                                            <small class="text-muted">
                                                @php
                                                    $uploaderRole = 'Unknown';
                                                    if ($file->uploadedBy) {
                                                        if ($file->uploadedBy->hasRole('teacher')) {
                                                            $uploaderRole = 'Teacher';
                                                        } elseif ($file->uploadedBy->hasRole('student')) {
                                                            $uploaderRole = 'Student';
                                                        } elseif ($file->uploadedBy->hasRole('admin')) {
                                                            $uploaderRole = 'Admin';
                                                        }
                                                    }
                                                @endphp
                                                Uploaded by {{ $file->uploadedBy->name ?? 'Unknown' }} ({{ $uploaderRole }}) on {{ $file->created_at->format('M d, Y H:i') }}
                                            </small>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="btn btn-sm btn-success mr-2">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ Storage::url($file->file_path) }}" download class="btn btn-sm btn-primary">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Student Files -->
                    @if($studentFiles->count() > 0)
                        <h5 class="mb-3">
                            <i class="fas fa-user-graduate text-success mr-2"></i>
                            Student Files
                        </h5>
                        <div class="list-group mb-4">
                            @foreach($studentFiles as $file)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file text-success mr-3"></i>
                                        <div>
                                            <h6 class="mb-1">{{ basename($file->file_path) }}</h6>
                                            <small class="text-muted">
                                                @php
                                                    $uploaderRole = 'Unknown';
                                                    if ($file->uploadedBy) {
                                                        if ($file->uploadedBy->hasRole('teacher')) {
                                                            $uploaderRole = 'Teacher';
                                                        } elseif ($file->uploadedBy->hasRole('student')) {
                                                            $uploaderRole = 'Student';
                                                        } elseif ($file->uploadedBy->hasRole('admin')) {
                                                            $uploaderRole = 'Admin';
                                                        }
                                                    }
                                                @endphp
                                                Uploaded by {{ $file->uploadedBy->name ?? 'Unknown' }} ({{ $uploaderRole }}) on {{ $file->created_at->format('M d, Y H:i') }}
                                            </small>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="btn btn-sm btn-success mr-2">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ Storage::url($file->file_path) }}" download class="btn btn-sm btn-primary">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Admin Files -->
                    @if($adminFiles->count() > 0)
                        <h5 class="mb-3">
                            <i class="fas fa-user-shield text-warning mr-2"></i>
                            Admin Files
                        </h5>
                        <div class="list-group mb-4">
                            @foreach($adminFiles as $file)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file text-warning mr-3"></i>
                                        <div>
                                            <h6 class="mb-1">{{ basename($file->file_path) }}</h6>
                                            <small class="text-muted">
                                                @php
                                                    $uploaderRole = 'Unknown';
                                                    if ($file->uploadedBy) {
                                                        if ($file->uploadedBy->hasRole('teacher')) {
                                                            $uploaderRole = 'Teacher';
                                                        } elseif ($file->uploadedBy->hasRole('student')) {
                                                            $uploaderRole = 'Student';
                                                        } elseif ($file->uploadedBy->hasRole('admin')) {
                                                            $uploaderRole = 'Admin';
                                                        }
                                                    }
                                                @endphp
                                                Uploaded by {{ $file->uploadedBy->name ?? 'Unknown' }} ({{ $uploaderRole }}) on {{ $file->created_at->format('M d, Y H:i') }}
                                            </small>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="btn btn-sm btn-success mr-2">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ Storage::url($file->file_path) }}" download class="btn btn-sm btn-primary">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Other Files -->
                    @if($otherFiles->count() > 0)
                        <h5 class="mb-3">
                            <i class="fas fa-file text-muted mr-2"></i>
                            Other Files
                        </h5>
                        <div class="list-group">
                            @foreach($otherFiles as $file)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file text-muted mr-3"></i>
                                        <div>
                                            <h6 class="mb-1">{{ basename($file->file_path) }}</h6>
                                            <small class="text-muted">
                                                @php
                                                    $uploaderRole = 'Unknown';
                                                    if ($file->uploadedBy) {
                                                        if ($file->uploadedBy->hasRole('teacher')) {
                                                            $uploaderRole = 'Teacher';
                                                        } elseif ($file->uploadedBy->hasRole('student')) {
                                                            $uploaderRole = 'Student';
                                                        } elseif ($file->uploadedBy->hasRole('admin')) {
                                                            $uploaderRole = 'Admin';
                                                        }
                                                    }
                                                @endphp
                                                Uploaded by {{ $file->uploadedBy->name ?? 'Unknown' }} ({{ $uploaderRole }}) on {{ $file->created_at->format('M d, Y H:i') }}
                                            </small>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="btn btn-sm btn-success mr-2">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="{{ Storage::url($file->file_path) }}" download class="btn btn-sm btn-primary">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if($project->files->count() == 0)
                        <div class="text-center py-5">
                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No files uploaded yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const fileInput = document.getElementById('file');
    const file = fileInput.files[0];
    const uploadBtn = document.getElementById('uploadBtn');
    const uploadStatus = document.getElementById('uploadStatus');
    const uploadMessage = document.getElementById('uploadMessage');
    const uploadProgress = document.getElementById('uploadProgress');
    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('progressText');
    const progressInfo = document.getElementById('progressInfo');

    if (!file) {
        alert('Please select a file to upload.');
        return;
    }

    // Check file size (10MB limit)
    const maxSize = 10 * 1024 * 1024; // 10MB
    if (file.size > maxSize) {
        uploadStatus.style.display = 'block';
        uploadStatus.className = 'mt-3 alert alert-danger';
        uploadMessage.textContent = 'File size exceeds 10MB limit.';
        return;
    }

    // Disable button and show progress
    uploadBtn.disabled = true;
    uploadBtn.textContent = 'Uploading...';
    uploadStatus.style.display = 'none';
    uploadProgress.style.display = 'block';

    // Determine if we should use chunked upload (files over 5MB)
    const chunkSize = 5 * 1024 * 1024; // 5MB chunks
    const useChunked = file.size > chunkSize;

    if (useChunked) {
        uploadChunkedFile(file, '{{ route("student.project.upload", $project->id) }}', '{{ csrf_token() }}');
    } else {
        uploadFileDirect(file, '{{ route("student.project.upload", $project->id) }}', '{{ csrf_token() }}');
    }

    function uploadFileDirect(file, url, csrfToken, retryCount = 0) {
        const maxRetries = 3;
        const xhr = new XMLHttpRequest();

        xhr.upload.addEventListener('progress', function(e) {
            if (e.lengthComputable) {
                const percentComplete = Math.round((e.loaded / e.total) * 100);
                progressBar.style.width = percentComplete + '%';
                progressBar.setAttribute('aria-valuenow', percentComplete);
                progressText.textContent = percentComplete + '%';
                progressInfo.textContent = `Uploading ${file.name}...`;
            }
        });

        xhr.addEventListener('load', function() {
            if (xhr.status === 200) {
                try {
                    const data = JSON.parse(xhr.responseText);
                    uploadProgress.style.display = 'none';
                    uploadStatus.style.display = 'block';

                    if (data.success) {
                        uploadStatus.className = 'mt-3 alert alert-success';
                        uploadMessage.textContent = data.message;
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        uploadStatus.className = 'mt-3 alert alert-danger';
                        uploadMessage.textContent = data.message;
                    }
                } catch (e) {
                    uploadStatus.style.display = 'block';
                    uploadStatus.className = 'mt-3 alert alert-danger';
                    uploadMessage.textContent = 'Upload failed: Invalid response from server.';
                }
            } else {
                // Retry logic for server errors
                if (xhr.status >= 500 && retryCount < maxRetries) {
                    progressInfo.textContent = `Upload failed, retrying... (${retryCount + 1}/${maxRetries})`;
                    setTimeout(() => {
                        uploadFileDirect(file, url, csrfToken, retryCount + 1);
                    }, 2000 * (retryCount + 1)); // Exponential backoff
                } else {
                    uploadProgress.style.display = 'none';
                    uploadStatus.style.display = 'block';
                    uploadStatus.className = 'mt-3 alert alert-danger';
                    uploadMessage.textContent = 'Upload failed. Please try again.';
                }
            }
        });

        xhr.addEventListener('error', function() {
            // Retry logic for network errors
            if (retryCount < maxRetries) {
                progressInfo.textContent = `Connection failed, retrying... (${retryCount + 1}/${maxRetries})`;
                setTimeout(() => {
                    uploadFileDirect(file, url, csrfToken, retryCount + 1);
                }, 2000 * (retryCount + 1)); // Exponential backoff
            } else {
                uploadProgress.style.display = 'none';
                uploadStatus.style.display = 'block';
                uploadStatus.className = 'mt-3 alert alert-danger';
                uploadMessage.textContent = 'Upload failed. Please check your connection and try again.';
            }
        });

        xhr.addEventListener('abort', function() {
            uploadProgress.style.display = 'none';
            uploadStatus.style.display = 'block';
            uploadStatus.className = 'mt-3 alert alert-warning';
            uploadMessage.textContent = 'Upload was cancelled.';
        });

        const formData = new FormData();
        formData.append('_token', csrfToken);
        formData.append('file', file);

        xhr.open('POST', url);
        xhr.send(formData);
    }

    function uploadChunkedFile(file, url, csrfToken) {
        const chunkSize = 1024 * 1024; // 1MB chunks
        const totalChunks = Math.ceil(file.size / chunkSize);
        let currentChunk = 0;
        let uploadId = Date.now().toString();

        progressInfo.textContent = `Preparing to upload ${file.name} in ${totalChunks} chunks...`;

        function uploadNextChunk() {
            if (currentChunk >= totalChunks) {
                // All chunks uploaded, finalize
                finalizeChunkedUpload(uploadId, url, csrfToken);
                return;
            }

            const start = currentChunk * chunkSize;
            const end = Math.min(start + chunkSize, file.size);
            const chunk = file.slice(start, end);

            const xhr = new XMLHttpRequest();
            const formData = new FormData();

            formData.append('_token', csrfToken);
            formData.append('file', chunk);
            formData.append('chunk_number', currentChunk);
            formData.append('total_chunks', totalChunks);
            formData.append('upload_id', uploadId);
            formData.append('original_filename', file.name);

            xhr.upload.addEventListener('progress', function(e) {
                if (e.lengthComputable) {
                    const chunkProgress = (e.loaded / e.total) * (1 / totalChunks);
                    const totalProgress = ((currentChunk + chunkProgress) / totalChunks) * 100;
                    const percentComplete = Math.round(totalProgress);
                    progressBar.style.width = percentComplete + '%';
                    progressBar.setAttribute('aria-valuenow', percentComplete);
                    progressText.textContent = percentComplete + '%';
                    progressInfo.textContent = `Uploading chunk ${currentChunk + 1} of ${totalChunks}...`;
                }
            });

            xhr.addEventListener('load', function() {
                if (xhr.status === 200) {
                    try {
                        const data = JSON.parse(xhr.responseText);
                        if (data.success) {
                            currentChunk++;
                            uploadNextChunk();
                        } else {
                            uploadProgress.style.display = 'none';
                            uploadStatus.style.display = 'block';
                            uploadStatus.className = 'mt-3 alert alert-danger';
                            uploadMessage.textContent = data.message;
                        }
                    } catch (e) {
                        uploadProgress.style.display = 'none';
                        uploadStatus.style.display = 'block';
                        uploadStatus.className = 'mt-3 alert alert-danger';
                        uploadMessage.textContent = 'Upload failed: Invalid response from server.';
                    }
                } else {
                    uploadProgress.style.display = 'none';
                    uploadStatus.style.display = 'block';
                    uploadStatus.className = 'mt-3 alert alert-danger';
                    uploadMessage.textContent = 'Upload failed. Please try again.';
                }
            });

            xhr.addEventListener('error', function() {
                uploadProgress.style.display = 'none';
                uploadStatus.style.display = 'block';
                uploadStatus.className = 'mt-3 alert alert-danger';
                uploadMessage.textContent = 'Upload failed. Please check your connection and try again.';
            });

            xhr.open('POST', url + '/chunk');
            xhr.send(formData);
        }

        uploadNextChunk();
    }

    function finalizeChunkedUpload(uploadId, url, csrfToken) {
        progressInfo.textContent = 'Finalizing upload...';

        const xhr = new XMLHttpRequest();
        const formData = new FormData();

        formData.append('_token', csrfToken);
        formData.append('upload_id', uploadId);
        formData.append('finalize', '1');

        xhr.addEventListener('load', function() {
            uploadProgress.style.display = 'none';
            uploadStatus.style.display = 'block';

            if (xhr.status === 200) {
                try {
                    const data = JSON.parse(xhr.responseText);
                    if (data.success) {
                        uploadStatus.className = 'mt-3 alert alert-success';
                        uploadMessage.textContent = data.message;
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        uploadStatus.className = 'mt-3 alert alert-danger';
                        uploadMessage.textContent = data.message;
                    }
                } catch (e) {
                    uploadStatus.className = 'mt-3 alert alert-danger';
                    uploadMessage.textContent = 'Upload failed: Invalid response from server.';
                }
            } else {
                uploadStatus.className = 'mt-3 alert alert-danger';
                uploadMessage.textContent = 'Upload failed. Please try again.';
            }
        });

        xhr.addEventListener('error', function() {
            uploadProgress.style.display = 'none';
            uploadStatus.style.display = 'block';
            uploadStatus.className = 'mt-3 alert alert-danger';
            uploadMessage.textContent = 'Upload failed. Please check your connection and try again.';
        });

        xhr.open('POST', url + '/finalize');
        xhr.send(formData);
    }

    // Reset form on completion
    function resetForm() {
        uploadBtn.disabled = false;
        uploadBtn.textContent = 'Upload File';
        uploadProgress.style.display = 'none';
        progressBar.style.width = '0%';
        progressBar.setAttribute('aria-valuenow', '0');
        progressText.textContent = '0%';
        progressInfo.textContent = '';
        fileInput.value = '';
    }

    // Add reset functionality to all completion handlers
    // This will be called in the respective success/error handlers
});
</script>
@endsection
