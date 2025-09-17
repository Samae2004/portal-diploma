@extends('pages.admin.layout')

@section('content')
    {{--1 Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
             <h2>Project Files</h2>
            </div>
        </div>
    </div>
    {{-- end of Title --}}

    {{-- Project Files by Classroom --}}
    <div class="table-responsive-sm">
    @if(isset($groupedFiles) && $groupedFiles->isNotEmpty())
        @foreach($groupedFiles as $classroomLabel => $filesInClassroom)
            <div class="mb-3">
                <h5 class="mb-2">{{ $classroomLabel }}</h5>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Project</th>
                            <th>File Type</th>
                            <th>Size</th>
                            <th>Uploaded By</th>
                            <th>Upload Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($filesInClassroom as $file)
                            <tr>
                                <td>{{ $file->original_name ?? basename($file->file_path) }}</td>
                                <td>{{ $file->project->name ?? ($file->project->title ?? 'N/A') }}</td>
                                <td>
                                    <span class="badge badge-secondary">
                                        {{ strtoupper($file->file_type ?? pathinfo($file->file_name ?? $file->file_path, PATHINFO_EXTENSION)) }}
                                    </span>
                                </td>
                                <td>
                                    @if(!empty($file->file_size) && is_numeric($file->file_size))
                                        {{ number_format($file->file_size / 1024 / 1024, 2) }} MB
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>{{ $file->uploadedBy->name ?? 'Unknown' }}</td>
                                <td>{{ $file->created_at ? $file->created_at->format('M d, Y') : '—' }}</td>
                                <td>
                                    {{-- Download --}}
                                    <a href="{{ route('pages.admin.project-files.download', $file->id) }}" class="btn btn-info btn-xs">Download</a>

                                    {{-- View / Show --}}
                                    <a href="{{ route('pages.admin.project-files.show', $file->id) }}" class="btn btn-primary btn-xs">View</a>

                                    {{-- Delete (form with DELETE to match controller route) --}}
                                    <form action="{{ route('pages.admin.project-files.delete', $file->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Delete this file?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach

        {{-- pagination (keeps paginator) --}}
        <div class="d-flex justify-content-center">
            {{ $files->links() }}
        </div>

    @else
        <div class="alert alert-info">
            No project files found.
        </div>
    @endif
</div>


@endsection

@section('custom-js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
<script src="/template-admin/js/perfect-scrollbar.min.js"></script>
<script src="/template-admin/js/bootstrap-select.js"></script>
<script src="/template-admin/js/custom.js"></script>

{{-- Project Management Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const projectManagementCollapse = document.getElementById('projectManagement');
        
        if (projectManagementCollapse) {
            projectManagementCollapse.classList.add('show');
            
            const parentLi = projectManagementCollapse.closest('li');
            if (parentLi) {
                parentLi.classList.add('active');
            }
            
            const toggleLink = document.querySelector('[data-toggle="collapse"][href="#projectManagement"]');
            if (toggleLink) {
                toggleLink.setAttribute('aria-expanded', 'true');
            }
        }
    });
</script>
@endsection