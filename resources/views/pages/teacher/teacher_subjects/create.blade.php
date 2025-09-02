@extends('pages.teacher.layout')

@section('custom-css')
<style>
.breadcrumb {
    background-color: #f8f9fa;
    border-radius: 6px;
    padding: 12px 20px;
}

.breadcrumb-item a {
    color: #007bff;
    text-decoration: none;
}

.breadcrumb-item a:hover {
    text-decoration: underline;
}

.form-actions {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid #dee2e6;
}

.help-item {
    padding: 1rem;
    border-left: 4px solid #007bff;
    background-color: #f8f9fa;
    margin-bottom: 1rem;
}

.teacher-avatar {
    flex-shrink: 0;
}

.alert {
    border: none;
    border-radius: 8px;
}

.alert-dismissible .close {
    padding: 0.75rem 1.25rem;
    color: inherit;
}

.btn {
    border-radius: 6px;
}

.card {
    border-radius: 10px;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.is-invalid {
    border-color: #dc3545;
}

.invalid-feedback {
    display: block;
}

.white_shd {
    background: #fff;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border-radius: 0.375rem;
}

.full.graph_head {
    background: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    padding: 1rem 1.5rem;
}

.full.progress_bar_inner {
    padding: 0;
}

.padding_infor_info {
    padding: 1.5rem;
}

.margin_bottom_30 {
    margin-bottom: 2rem;
}

.heading1.margin_0 h2 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
    color: #495057;
}

/* Section selection styles */
.section-checkbox {
    margin-right: 10px;
}

.section-item {
    padding: 10px 15px;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    margin-bottom: 10px;
    transition: all 0.3s ease;
}

.section-item:hover {
    background-color: #f8f9fa;
    border-color: #007bff;
}

.section-item.selected {
    background-color: #e7f3ff;
    border-color: #007bff;
}

.section-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-name {
    font-weight: 600;
    color: #495057;
}

.section-details {
    font-size: 0.9em;
    color: #6c757d;
}

.select-all-sections {
    margin-bottom: 15px;
}

.sections-container {
    max-height: 300px;
    overflow-y: auto;
    padding-right: 10px;
}

.sections-container::-webkit-scrollbar {
    width: 6px;
}

.sections-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.sections-container::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.sections-container::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Loading state styles */
.btn.loading {
    pointer-events: none;
}

.btn .fa-spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.selected-sections-count {
    background: #007bff;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.8em;
    margin-left: 10px;
}
</style>

    
@endsection

@section('content')

<div class="midde_cont">
    <div class="container-fluid">
        <div class="row column_title">
            <div class="col-md-12">
                <div class="page_title">
                    <h2>Create New Classroom</h2>
                </div>
            </div>
        </div>

        <!-- Breadcrumb -->
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('teacher') }}">
                                <i class="fa fa-home"></i> Dashboard
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('teacher.teacher_subjects.index') }}">
                                <i class="fa fa-chalkboard-teacher"></i> My Classrooms
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fa fa-plus"></i> Create Classroom
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Create Classroom Form -->
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <div class="heading1 margin_0">
                            <h2><i class="fa fa-plus-circle"></i> Create New Classroom</h2>
                        </div>
                    </div>
                    <div class="full progress_bar_inner">
                        <div class="padding_infor_info">
                            
                            <!-- Display Validation Errors -->
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <h4><i class="fa fa-exclamation-triangle"></i> Please fix the following errors:</h4>
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- Form uses the correct route that matches your route definition -->
                            <form action="{{ route('teacher.store.classroom') }}" method="POST" id="createClassroomForm">
                                @csrf
                                
                                <div class="form-group">
                                    <label for="subject_id" class="form-label">
                                        <i class="fa fa-book"></i> Select Subject <span class="text-danger">*</span>
                                    </label>
                                    <select name="subject_id" id="subject_id" class="form-control @error('subject_id') is-invalid @enderror" required>
                                        <option value="">-- Choose a Subject --</option>
                                        @forelse($subjects as $subject)
                                            <option value="{{ $subject->id }}" 
                                                    data-code="{{ $subject->code ?? 'N/A' }}" 
                                                    data-description="{{ $subject->description ?? 'No description available' }}"
                                                    {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                                {{ $subject->name }} 
                                                @if($subject->code)
                                                    ({{ $subject->code }})
                                                @endif
                                            </option>
                                        @empty
                                            <option value="" disabled>No subjects available</option>
                                        @endforelse
                                    </select>
                                    @error('subject_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="fa fa-info-circle"></i> Select the subject for your new classroom
                                    </small>
                                </div>

                                <!-- Section Selection -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa fa-users"></i> Select Sections <span class="text-danger">*</span>
                                        <span id="selectedCount" class="selected-sections-count" style="display: none;">0 selected</span>
                                    </label>
                                    
                                    @if($sections && $sections->count() > 0)
                                        <!-- Select All Option -->
                                        <div class="select-all-sections">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="selectAllSections">
                                                <label class="custom-control-label" for="selectAllSections">
                                                    <strong>Select All Sections</strong>
                                                </label>
                                            </div>
                                        </div>

                                        <!-- Sections List -->
                                        <div class="sections-container">
                                            @foreach($sections as $section)
                                                <div class="section-item" data-section-id="{{ $section->id }}">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" 
                                                               class="custom-control-input section-checkbox" 
                                                               id="section_{{ $section->id }}" 
                                                               name="section_ids[]" 
                                                               value="{{ $section->id }}"
                                                               {{ in_array($section->id, old('section_ids', [])) ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="section_{{ $section->id }}">
                                                            <div class="section-info">
                                                                <div>
                                                                    <div class="section-name">{{ $section->name }}</div>
                                                                    <div class="section-details">
                                                                        <i class="fa fa-graduation-cap"></i> Section ID: {{ $section->id }}
                                                                        @if($section->students_count ?? false)
                                                                            | <i class="fa fa-user"></i> {{ $section->students_count }} students
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <i class="fa fa-info-circle"></i> No sections are available. Please contact the administrator to create sections first.
                                        </div>
                                    @endif

                                    @error('section_ids')
                                        <div class="invalid-feedback" style="display: block;">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    @error('section_ids.*')
                                        <div class="invalid-feedback" style="display: block;">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    
                                    <small class="form-text text-muted">
                                        <i class="fa fa-info-circle"></i> Select one or more sections for your classroom. Students from selected sections will be able to access this classroom.
                                    </small>
                                </div>

                                <!-- Subject Preview Card -->
                                <div id="subjectPreview" class="card border-info mb-3" style="display: none;">
                                    <div class="card-header bg-info text-white">
                                        <h5 class="card-title mb-0">
                                            <i class="fa fa-eye"></i> Subject Preview
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>Subject Name:</strong> <span id="previewName">-</span></p>
                                                <p><strong>Subject Code:</strong> <span id="previewCode">-</span></p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>Description:</strong></p>
                                                <p id="previewDescription" class="text-muted">-</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Current Teacher Info -->
                                <div class="card border-light mb-3">
                                    <div class="card-header bg-light">
                                        <h5 class="card-title mb-0">
                                            <i class="fa fa-user-tie"></i> Classroom Teacher
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="teacher-avatar mr-3">
                                                <i class="fa fa-user-circle fa-3x text-primary"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-1">{{ Auth::user()->name }}</h5>
                                                <p class="text-muted mb-0">{{ Auth::user()->email }}</p>
                                                <small class="text-success">
                                                    <i class="fa fa-check-circle"></i> Currently logged in teacher
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Duplicate Check Warning (if applicable) -->
                                <div id="duplicateWarning" class="alert alert-warning" style="display: none;">
                                    <i class="fa fa-exclamation-triangle"></i> 
                                    <strong>Note:</strong> You may already have a classroom for this subject. Please check your existing classrooms before proceeding.
                                </div>

                                <!-- Form Actions -->
                                <div class="form-actions">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <a href="{{ route('teacher.teacher_subjects.index') }}" class="btn btn-secondary btn-block">
                                                <i class="fa fa-times"></i> Cancel
                                            </a>
                                        </div>
                                        <div class="col-md-6">
                                            <button type="submit" class="btn btn-primary btn-block" id="submitBtn">
                                                <i class="fa fa-save"></i> Create Classroom
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- No Subjects Available Message -->
        @if($subjects->isEmpty())
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="white_shd full margin_bottom_30">
                        <div class="full progress_bar_inner">
                            <div class="padding_infor_info text-center">
                                <i class="fa fa-book fa-3x text-muted mb-3"></i>
                                <h4 class="text-muted">No Subjects Available</h4>
                                <p class="text-muted">There are currently no subjects available to create a classroom. Please contact the administrator to add subjects.</p>
                                <a href="{{ route('teacher') }}" class="btn btn-primary">
                                    <i class="fa fa-arrow-left"></i> Back to Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Help Section -->
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <div class="heading1 margin_0">
                            <h2><i class="fa fa-question-circle"></i> Need Help?</h2>
                        </div>
                    </div>
                    <div class="full progress_bar_inner">
                        <div class="padding_infor_info">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="help-item">
                                        <h5><i class="fa fa-lightbulb text-warning"></i> What is a Classroom?</h5>
                                        <p class="text-muted">A classroom is your virtual space where you can manage a specific subject, students, assignments, and course materials.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="help-item">
                                        <h5><i class="fa fa-users text-info"></i> Selecting Sections</h5>
                                        <p class="text-muted">Choose which sections will have access to this classroom. You can select multiple sections for the same subject.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="help-item">
                                        <h5><i class="fa fa-shield-alt text-success"></i> Duplicate Prevention</h5>
                                        <p class="text-muted">The system prevents you from creating multiple classrooms for the same subject-section combination.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="help-item">
                                        <h5><i class="fa fa-cog text-primary"></i> Next Steps</h5>
                                        <p class="text-muted">Once created, you can customize your classroom settings, add assignments, and begin creating course content for the selected sections.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
  
</div>



@endsection

@section('custom-js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Popper.js (required for Bootstrap 4 modals and dropdowns) -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

<!-- Bootstrap 4 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

<!-- Your template's original scripts (if any) -->
<script src="/template-admin/js/perfect-scrollbar.min.js"></script>
<script src="/template-admin/js/bootstrap-select.js"></script>
<script src="/template-admin/js/custom.js"></script>
    
<script>
document.addEventListener('DOMContentLoaded', function() {
    const subjectSelect = document.getElementById('subject_id');
    const previewCard = document.getElementById('subjectPreview');
    const previewName = document.getElementById('previewName');
    const previewCode = document.getElementById('previewCode');
    const previewDescription = document.getElementById('previewDescription');
    const submitBtn = document.getElementById('submitBtn');
    const duplicateWarning = document.getElementById('duplicateWarning');
    const selectAllCheckbox = document.getElementById('selectAllSections');
    const sectionCheckboxes = document.querySelectorAll('.section-checkbox');
    const selectedCount = document.getElementById('selectedCount');

    // Check if elements exist before adding event listeners
    if (!subjectSelect || !submitBtn) {
        console.warn('Required form elements not found');
        return;
    }

    // Subject selection handling
    subjectSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (this.value) {
            // Show preview
            if (previewCard) {
                previewCard.style.display = 'block';
                if (previewName) previewName.textContent = selectedOption.text.split('(')[0].trim();
                if (previewCode) previewCode.textContent = selectedOption.getAttribute('data-code') || 'N/A';
                if (previewDescription) previewDescription.textContent = selectedOption.getAttribute('data-description') || 'No description available';
            }
            
            // Hide duplicate warning for now (you can enhance this with AJAX check)
            if (duplicateWarning) {
                duplicateWarning.style.display = 'none';
            }
        } else {
            // Hide preview
            if (previewCard) {
                previewCard.style.display = 'none';
            }
        }
        
        updateSubmitButton();
    });

    // Section selection handling
    function updateSelectedCount() {
        const checkedSections = document.querySelectorAll('.section-checkbox:checked');
        const count = checkedSections.length;
        
        if (selectedCount) {
            if (count > 0) {
                selectedCount.textContent = `${count} selected`;
                selectedCount.style.display = 'inline';
            } else {
                selectedCount.style.display = 'none';
            }
        }
        
        // Update visual state of section items
        document.querySelectorAll('.section-item').forEach(item => {
            const checkbox = item.querySelector('.section-checkbox');
            if (checkbox && checkbox.checked) {
                item.classList.add('selected');
            } else {
                item.classList.remove('selected');
            }
        });
        
        updateSubmitButton();
    }

    // Select All functionality
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            sectionCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSelectedCount();
        });
    }

    // Individual section checkbox handling
    sectionCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectedCount();
            
            // Update "Select All" checkbox state
            if (selectAllCheckbox) {
                const totalCheckboxes = sectionCheckboxes.length;
                const checkedCheckboxes = document.querySelectorAll('.section-checkbox:checked').length;
                
                if (checkedCheckboxes === totalCheckboxes) {
                    selectAllCheckbox.checked = true;
                    selectAllCheckbox.indeterminate = false;
                } else if (checkedCheckboxes > 0) {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = true;
                } else {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = false;
                }
            }
        });
    });

    // Update submit button state
    function updateSubmitButton() {
        const hasSubject = subjectSelect.value !== '';
        const hasSection = document.querySelectorAll('.section-checkbox:checked').length > 0;
        const canSubmit = hasSubject && hasSection;
        
        if (canSubmit) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('btn-secondary');
            submitBtn.classList.add('btn-primary');
            submitBtn.innerHTML = '<i class="fa fa-save"></i> Create Classroom';
        } else {
            submitBtn.disabled = true;
            submitBtn.classList.remove('btn-primary');
            submitBtn.classList.add('btn-secondary');
            
            if (!hasSubject && !hasSection) {
                submitBtn.innerHTML = '<i class="fa fa-save"></i> Select Subject & Sections';
            } else if (!hasSubject) {
                submitBtn.innerHTML = '<i class="fa fa-save"></i> Select a Subject First';
            } else if (!hasSection) {
                submitBtn.innerHTML = '<i class="fa fa-save"></i> Select at Least One Section';
            }
        }
    }

    // Form submission handling
    const form = document.getElementById('createClassroomForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const hasSubject = subjectSelect.value !== '';
            const hasSection = document.querySelectorAll('.section-checkbox:checked').length > 0;
            
            if (!hasSubject || !hasSection) {
                e.preventDefault();
                
                let message = 'Please ';
                if (!hasSubject && !hasSection) {
                    message += 'select a subject and at least one section';
                } else if (!hasSubject) {
                    message += 'select a subject';
                } else if (!hasSection) {
                    message += 'select at least one section';
                }
                message += ' before creating the classroom.';
                
                alert(message);
                return false;
            }
            
            // Add loading state
            submitBtn.disabled = true;
            submitBtn.classList.add('loading');
            submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Creating Classroom...';
        });
    }

    // Initial state setup
    updateSelectedCount();
    updateSubmitButton();

    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert:not(.alert-danger)');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert.classList.contains('fade')) {
                alert.classList.remove('show');
            }
        }, 5000);
    });
});

// Optional: AJAX function to check for duplicate classrooms
function checkForDuplicateClassroom(subjectId) {
    // This can be implemented to make an AJAX call to check if teacher already has this subject
    // fetch(`/teacher/classroom/check-duplicate/${subjectId}`)
    //     .then(response => response.json())
    //     .then(data => {
    //         const duplicateWarning = document.getElementById('duplicateWarning');
    //         if (data.exists && duplicateWarning) {
    //             duplicateWarning.style.display = 'block';
    //         }
    //     });
}
</script>
@endsection