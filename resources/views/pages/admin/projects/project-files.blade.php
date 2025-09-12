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

    {{-- Project Files Content --}}
    <div class="row">
        <div class="col-md-12">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>Project File Management</h2>
                    </div>
                </div>
                <div class="full price_table padding_infor_info">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="table-responsive-sm">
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
    @forelse($files as $file)
        <tr>
            {{-- File name (fallback to filename from path when original_name missing) --}}
            <td>{{ $file->original_name ?? $file->file_name ?? basename($file->file_path) }}</td>

            {{-- Project name (different projects may use 'name' or 'title') --}}
            <td>{{ $file->project->name ?? $file->project->title ?? 'N/A' }}</td>

            {{-- File type (fallback to extension from path) --}}
            @php
                $ft = $file->file_type ?? pathinfo($file->file_path, PATHINFO_EXTENSION);
                $ftLabel = strtoupper($ft ?? 'N/A');
            @endphp
            <td><span class="badge badge-pill badge-light">{{ $ftLabel }}</span></td>

            {{-- Size (if you have file_size column, show it; otherwise N/A) --}}
            <td>
                @if(!empty($file->file_size))
                    {{ number_format($file->file_size / 1048576, 2) }} MB
                @else
                    N/A
                @endif
            </td>

            {{-- Uploaded By (safely using relation if available) --}}
            <td>{{ $file->uploadedBy->name ?? 'N/A' }}</td>

            {{-- Upload Date --}}
            <td>{{ $file->created_at ? $file->created_at->format('M d, Y') : 'N/A' }}</td>

            {{-- Actions: use the route names that exist in your routes file --}}
            <td>
                {{-- Download --}}
                <a href="{{ route('pages.admin.project-files.download', $file->id) }}" class="btn btn-info btn-xs">Download</a>

                {{-- View --}}
                <a href="{{ route('pages.admin.project-files.show', $file->id) }}" class="btn btn-primary btn-xs">View</a>

                {{-- Delete: uses your DELETE route name pages.admin.project-files.delete --}}
                <!-- <form action="{{ route('pages.admin.project-files.delete', $file->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete this file?')">Delete</button>
                </form> -->
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center text-muted">No project files available.</td>
        </tr>
    @endforelse
</tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End Project Files Content --}}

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