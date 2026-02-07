@extends('pages.admin.layout')

@section('content')
    {{-- Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
                <h2>Student Project Submissions</h2>
            </div>
        </div>
    </div>
    {{-- End of Title --}}

    {{-- Grading Content --}}
    <div class="row">
        <div class="col-md-12">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>Pending Student Submissions</h2>
                    </div>
                </div>
                <div class="full price_table padding_infor_info">
                    <div class="row">
                        <div class="col-lg-12">
                            @if($pendingFiles->count() > 0)
                            <div class="table-responsive-sm">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Project Title</th>
                                            <th>Student</th>
                                            <th>Subject</th>
                                            <th>File Name</th>
                                            <th>Submission Date</th>
                                            <th>File Size</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pendingFiles as $file)
                                        <tr>
                                            <td>
                                                <strong>{{ $file->project->name }}</strong>
                                                @if($file->project->description)
                                                <br><small class="text-muted">{{ Str::limit($file->project->description, 50) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div>
                                                        <strong>{{ $file->uploadedBy->name }}</strong>
                                                        <br><small class="text-muted">{{ $file->uploadedBy->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <strong>{{ $file->project->teacherSubject->subject->name }}</strong>
                                            </td>
                                            <td>
                                                <i class="fas fa-file-{{ \App\Helpers\FileHelper::getFileIcon($file->file_path) }} mr-2"></i>
                                                {{ basename($file->file_path) }}
                                            </td>
                                            <td>
                                                {{ $file->created_at->format('M d, Y H:i') }}
                                            </td>
                                            <td>
                                                @php
                                                    $filePath = storage_path('app/public/' . $file->file_path);
                                                    $fileSize = file_exists($filePath) ? \App\Helpers\FileHelper::formatFileSize(filesize($filePath)) : 'N/A';
                                                @endphp
                                                {{ $fileSize }}
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group" aria-label="File actions">
                                                    <a href="{{ route('pages.admin.project-files.download', $file->id) }}"
                                                       class="btn btn-outline-info btn-sm mr-1"
                                                       title="Download File"
                                                       target="_blank">
                                                        <i class="fas fa-download"></i> Download
                                                    </a>
                                                    <button class="btn btn-outline-success btn-sm mr-1 teacher-approve-btn"
                                                            data-file-id="{{ $file->id }}"
                                                            data-project-name="{{ $file->project->name }}"
                                                            data-student-name="{{ $file->uploadedBy->name }}"
                                                            title="Approve this submission">
                                                        <i class="fas fa-check"></i> Approve
                                                    </button>
                                                    <button class="btn btn-outline-danger btn-sm teacher-reject-btn"
                                                            data-file-id="{{ $file->id }}"
                                                            data-project-name="{{ $file->project->name }}"
                                                            data-student-name="{{ $file->uploadedBy->name }}"
                                                            title="Reject this submission">
                                                        <i class="fas fa-times"></i> Reject
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-4">
                                {{ $pendingFiles->links() }}
                            </div>
                            @else
                            <div class="text-center py-5">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <h4>No Pending Submissions</h4>
                                <p class="text-muted">All student submissions have been reviewed.</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End Grading Content --}}

@endsection

@section('custom-js')
{{-- Teacher Grading Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle teacher approve button clicks
        document.querySelectorAll('.teacher-approve-btn').forEach(button => {
            button.addEventListener('click', function() {
                const fileId = this.getAttribute('data-file-id');
                const projectName = this.getAttribute('data-project-name');
                const studentName = this.getAttribute('data-student-name');

                if (confirm(`Are you sure you want to approve "${projectName}" submitted by ${studentName}? This will send it to admin for final approval.`)) {
                    teacherApproveFile(fileId, this);
                }
            });
        });

        // Handle teacher reject button clicks
        document.querySelectorAll('.teacher-reject-btn').forEach(button => {
            button.addEventListener('click', function() {
                const fileId = this.getAttribute('data-file-id');
                const projectName = this.getAttribute('data-project-name');
                const studentName = this.getAttribute('data-student-name');

                if (confirm(`Are you sure you want to reject "${projectName}" submitted by ${studentName}?`)) {
                    teacherRejectFile(fileId, this);
                }
            });
        });
    });

    // Function to approve a file (teacher approval)
    function teacherApproveFile(fileId, buttonElement) {
        buttonElement.disabled = true;
        buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        fetch(`/teacher/files/${fileId}/approve`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the row from the table
                buttonElement.closest('tr').remove();
                showAlert('File approved and sent to admin for final approval!', 'success');
            } else {
                showAlert('Error: ' + data.message, 'danger');
                buttonElement.disabled = false;
                buttonElement.innerHTML = '<i class="fas fa-check"></i> Approve';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred while approving the file.', 'danger');
            buttonElement.disabled = false;
            buttonElement.innerHTML = '<i class="fas fa-check"></i> Approve';
        });
    }

    // Function to reject a file (teacher rejection)
    function teacherRejectFile(fileId, buttonElement) {
        buttonElement.disabled = true;
        buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        fetch(`/teacher/files/${fileId}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the row from the table
                buttonElement.closest('tr').remove();
                showAlert('File rejected successfully!', 'success');
            } else {
                showAlert('Error: ' + data.message, 'danger');
                buttonElement.disabled = false;
                buttonElement.innerHTML = '<i class="fas fa-times"></i> Reject';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred while rejecting the file.', 'danger');
            buttonElement.disabled = false;
            buttonElement.innerHTML = '<i class="fas fa-times"></i> Reject';
        });
    }

    // Function to show alerts
    function showAlert(message, type) {
        // Create alert element
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        `;

        // Insert at the top of the page content
        const container = document.querySelector('.white_shd');
        container.insertBefore(alertDiv, container.firstChild);

        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                $(alertDiv).alert('close');
            }
        }, 5000);
    }
</script>
@endsection
