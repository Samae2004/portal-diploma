@extends('pages.admin.layout')

@section('content')
    {{-- Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
             <h2>Create Project</h2>
            </div>
        </div>
    </div>

    {{-- Create Project Form --}}
    <div class="row">
        <div class="col-md-12">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>New Project Creation</h2>
                    </div>
                </div>
                <div class="full price_table padding_infor_info">
                    <div class="row">
                        <div class="col-lg-12">
                            <form class="form-horizontal" action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                {{-- Project Title --}}
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Project Title</label>
                                    <div class="col-sm-10">
                                        <input type="text" name="name" class="form-control" placeholder="Enter project title" required>
                                    </div>
                                </div>

                                {{-- Description --}}
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Description</label>
                                    <div class="col-sm-10">
                                        <textarea name="description" class="form-control" rows="4" placeholder="Enter project description"></textarea>
                                    </div>
                                </div>


                                <!-- AL Classroom Selection -->
                                {{-- Classroom Selection --}}
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Select Classroom</label>
                                    <div class="col-sm-10">
                                        <select name="teacher_subject_id" class="form-control" required>
                                            <option value="">-- Choose Classroom --</option>
                                            @foreach($classrooms as $classroom)
                                                <option value="{{ $classroom->id }}">
                                                    {{ $classroom->subject->name }}
                                                    <p> / </p>
                                                    {{ $classroom->section->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <!-- End AL Classroom Selection -->


                                {{-- Project Files --}}
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Upload Files</label>
                                    <div class="col-sm-10">
                                        <input type="file" name="files[]" multiple class="form-control">
                                        <small class="form-text text-muted">You can upload multiple files (PDF, DOC, PPTX, images, etc.)</small>
                                    </div>
                                </div>

                                {{-- Optional: Project Type --}}
                                <!-- <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Project Type</label>
                                    <div class="col-sm-10">
                                        <select name="type" class="form-control">
                                            <option value="Web Development">Web Development</option>
                                            <option value="Mobile Development">Mobile Development</option>
                                            <option value="Desktop Application">Desktop Application</option>
                                            <option value="Database Design">Database Design</option>
                                            <option value="System Integration">System Integration</option>
                                        </select>
                                    </div>
                                </div> -->

                                {{-- Optional: Priority --}}
                                <!-- <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Priority</label>
                                    <div class="col-sm-10">
                                        <select name="priority" class="form-control">
                                            <option value="Low">Low</option>
                                            <option value="Medium">Medium</option>
                                            <option value="High">High</option>
                                            <option value="Critical">Critical</option>
                                        </select>
                                    </div>
                                </div> -->

                                {{-- Optional: Status --}}
                                <!-- <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Status</label>
                                    <div class="col-sm-10">
                                        <select name="status" class="form-control">
                                            <option value="Planning">Planning</option>
                                            <option value="In Progress">In Progress</option>
                                            <option value="On Hold">On Hold</option>
                                            <option value="Review">Review</option>
                                            <option value="Completed">Completed</option>
                                        </select>
                                    </div>
                                </div> -->

                                {{-- Form Buttons --}}
                                <div class="form-group row">
                                    <div class="col-sm-10 offset-sm-2">
                                        <button type="submit" class="btn btn-primary">Create Project</button>
                                        <a href="{{ route('projects.index') }}" class="btn btn-secondary ml-2">Cancel</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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