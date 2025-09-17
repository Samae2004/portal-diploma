@extends('pages.admin.layout')

@section('custom-css')
<style>
.student-info strong {
    font-size: 14px;
}
.contact-info {
    font-size: 12px;
}
.contact-info i {
    width: 15px;
}
.badge-pink {
    background-color: #e91e63;
    color: white;
}
.btn-group .btn {
    margin-right: 2px;
}
.alert-info {
    border-left: 4px solid #17a2b8;
}
.modal-header.bg-warning {
    background-color: #ffc107 !important;
}
.modal-header.bg-danger {
    background-color: #dc3545 !important;
}
</style>
@endsection

@section('content')
 {{--1 Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
                
             <h2>Students Management</h2>
            </div>
        </div>
    </div>
    {{-- end of Title --}}


<div class="container-fluid">
    <a href="{{ url()->previous() }}" class="btn btn-secondary mb-3">← Go Back</a>
    <div class="row">
        <div class="col-12">
            <div class="white_shd full margin_bottom_30">
                
                
                <!-- Filter Section -->
                <div class="full price_table padding_infor_info">
                    <div class="row">
                        <div class="col-12">
                            <form method="GET" action="{{ route('student-manage.index') }}" class="mb-4">
                                <div class="row align-items-end">
                                    <!-- Search Bar -->
                                    <div class="col-md-4 mb-3">
                                        <label class="form_label">Search Students</label>
                                        <div class="input-group">
                                            <input type="text" 
                                                   name="search" 
                                                   class="form-control" 
                                                   placeholder="Search by name, contact, or email..."
                                                   value="{{ request('search') }}">
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i class="fa fa-search"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Batch Filter -->
                                    <div class="col-md-3 mb-3">
                                        <label class="form_label">Filter by Batch</label>
                                        <select name="batch" class="form-control">
                                            <option value="">All Batches</option>
                                            @foreach($batches as $batch)
                                                <option value="{{ $batch->batch }}" 
                                                        {{ request('batch') == $batch->batch ? 'selected' : '' }}>
                                                    {{ $batch->batch }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Section Filter -->
                                    <div class="col-md-3 mb-3">
                                        <label class="form_label">Filter by Section</label>
                                        <select name="section_id" class="form-control">
                                            <option value="">All Sections</option>
                                            @foreach($sections as $section)
                                                <option value="{{ $section->id }}" 
                                                        {{ request('section_id') == $section->id ? 'selected' : '' }}>
                                                    {{ $section->name }} ({{ $section->code }}) - {{ $section->batch }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Filter Buttons -->
                                    <div class="col-md-2 mb-3">
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fa fa-filter"></i> Filter
                                        </button>
                                        
                                        <a href="{{ route('student-manage.index') }}" class="btn btn-secondary btn-block mt-2">
                                            <i class="fa fa-refresh"></i> Clear
                                        </a>
                                        
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Results Summary -->
                <div class="full padding_infor_info">
                    <div class="row">
                        <div class="col-12">
                            <!-- Success Alert -->
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show mt-2">
                                    {{ session('success') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            <!-- Error Alert -->
                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            <!-- Info Alert for Student Count -->
                            <div class="alert alert-info">
                                <i class="fa fa-info-circle"></i>
                                Showing {{ $students->count() }} of {{ $students->total() }} students
                                @if(request('search') || request('batch') || request('section_id'))
                                    (filtered results)
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Students Table -->
                <div class="full padding_infor_info">
                    <div class="row">
                        <div class="col-12">
                            <div class="table_section padding_infor_info">
                                <div class="table-responsive-sm">
                                    @if($students->count() > 0)
                                        <table class="table table-hover">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Student Name</th>
                                                    <th>Contact Info</th>
                                                    <th>Section</th>
                                                    <th>Batch</th>
                                                    <th>Age</th>
                                                    <th>Sex</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($students as $index => $student)
                                                    <tr>
                                                        <td>{{ $students->firstItem() + $index }}</td>
                                                        <td>
                                                            <div class="student-info">
                                                                <strong>
                                                                    {{ $student->last_name }}, {{ $student->first_name }}
                                                                    @if($student->middle_name)
                                                                        {{ substr($student->middle_name, 0, 1) }}.
                                                                    @endif
                                                                    @if($student->extension_name)
                                                                        {{ $student->extension_name }}
                                                                    @endif
                                                                </strong>
                                                                <br>
                                                                <small class="text-muted">
                                                                    Grade: {{ $student->highest_grade_completed }}
                                                                </small>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="contact-info">
                                                                <i class="fa fa-phone"></i> {{ $student->contact_number }}<br>
                                                                <i class="fa fa-envelope"></i> {{ $student->email_address }}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-info">
                                                                {{ $student->section->name ?? 'N/A' }}
                                                            </span>
                                                            @if($student->section && $student->section->code)
                                                                <br><small class="text-muted">{{ $student->section->code }}</small>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($student->section && $student->section->batch)
                                                                <span class="badge badge-secondary">
                                                                    {{ $student->section->batch }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">N/A</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $student->age }}</td>
                                                        <td>
                                                            <span class="badge {{ $student->sex === 'Male' ? 'badge-primary' : 'badge-pink' }}">
                                                                {{ $student->sex }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge badge-success">Active</span>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group" role="group">
                                                                <a href="{{ route('student-manage.show', $student) }}" 
                                                                   class="btn btn-sm btn-info" title="View">
                                                                    <i class="fa fa-eye"></i>
                                                                </a>
                                                               <button type="button" 
                                                                    class="btn btn-sm btn-warning" 
                                                                    title="Edit"
                                                                    data-student-id="{{ $student->id }}"
                                                                    data-first-name="{{ $student->first_name }}"
                                                                    data-last-name="{{ $student->last_name }}"
                                                                    data-middle-name="{{ $student->middle_name }}"
                                                                    data-extension-name="{{ $student->extension_name }}"
                                                                    data-contact-number="{{ $student->contact_number }}"
                                                                    data-email-address="{{ $student->email_address }}"
                                                                    data-street-no="{{ $student->street_no }}"
                                                                    data-street-address="{{ $student->street_address }}"
                                                                    data-barangay="{{ $student->barangay }}"
                                                                    data-municipality-city="{{ $student->municipality_city }}"
                                                                    data-district-province="{{ $student->district_province }}"
                                                                    data-sex="{{ $student->sex }}"
                                                                    data-date-of-birth="{{ \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') }}"
                                                                    data-age="{{ $student->age }}"
                                                                    data-civil-status="{{ $student->civil_status }}"
                                                                    data-highest-grade-completed="{{ $student->highest_grade_completed }}"
                                                                    data-nationality="{{ $student->nationality }}"
                                                                    data-section-id="{{ $student->section_id }}"
                                                                    onclick="openEditModal(this)">
                                                                <i class="fa fa-edit"></i>
                                                        </button>

                                                                <button type="button" 
                                                                        class="btn btn-sm btn-danger" 
                                                                        title="Delete"
                                                                        onclick="confirmDelete({{ $student->id }}, '{{ $student->first_name }} {{ $student->last_name }}')">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <div class="text-center py-4">
                                            <i class="fa fa-users fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No students found</h5>
                                            <p class="text-muted">
                                                @if(request('search') || request('batch') || request('section_id'))
                                                    Try adjusting your filters or search terms.
                                                @else
                                                    Start by adding some students to the system.
                                                @endif
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                @if($students->hasPages())
                    <div class="full padding_infor_info">
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-center">
                                    {{ $students->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Edit Student Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1" role="dialog" aria-labelledby="editStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editStudentModalLabel">
                    <i class="fa fa-edit"></i> Edit Student
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editStudentForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <!-- Personal Information -->
                        <div class="col-md-6">
                            <h6 class="text-primary mb-3"><i class="fa fa-user"></i> Personal Information</h6>
                            
                            <div class="form-group">
                                <label class="form_label">First Name</label>
                                <input type="text" class="form-control" id="edit_first_name" name="first_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form_label">Last Name</label>
                                <input type="text" class="form-control" id="edit_last_name" name="last_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form_label">Middle Name</label>
                                <input type="text" class="form-control" id="edit_middle_name" name="middle_name">
                            </div>
                            
                            <div class="form-group">
                                <label class="form_label">Extension Name</label>
                                <input type="text" class="form-control" id="edit_extension_name" name="extension_name" placeholder="Jr., Sr., III, etc.">
                            </div>

                            <div class="form-group">
                                <label class="form_label">Sex</label>
                                <select class="form-control" id="edit_sex" name="sex" required>
                                    <option value="">Select Sex</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form_label">Date of Birth</label>
                                <input type="text" class="form-control" id="edit_date_of_birth" name="date_of_birth" required>
                            </div>

                            <div class="form-group">
                                <label class="form_label">Age</label>
                                <input type="number" class="form-control" id="edit_age" name="age" required min="1" max="150">
                            </div>

                            <div class="form-group">
                                <label class="form_label">Civil Status</label>
                                <select class="form-control" id="edit_civil_status" name="civil_status" required>
                                    <option value="">Select Civil Status</option>
                                    <option value="Single">Single</option>
                                    <option value="Married">Married</option>
                                    <option value="Divorced">Divorced</option>
                                    <option value="Widowed">Widowed</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form_label">Nationality</label>
                                <input type="text" class="form-control" id="edit_nationality" name="nationality" value="Filipino">
                            </div>
                        </div>

                        <!-- Contact & Address Information -->
                        <div class="col-md-6">
                            <h6 class="text-success mb-3"><i class="fa fa-phone"></i> Contact Information</h6>
                            
                            <div class="form-group">
                                <label class="form_label">Contact Number</label>
                                <input type="text" class="form-control" id="edit_contact_number" name="contact_number" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form_label">Email Address</label>
                                <input type="email" class="form-control" id="edit_email_address" name="email_address" required>
                            </div>

                            <h6 class="text-info mb-3 mt-4"><i class="fa fa-map-marker"></i> Address Information</h6>
                            
                            <div class="form-group">
                                <label class="form_label">Street No.</label>
                                <input type="text" class="form-control" id="edit_street_no" name="street_no">
                            </div>
                            
                            <div class="form-group">
                                <label class="form_label">Street Address</label>
                                <input type="text" class="form-control" id="edit_street_address" name="street_address" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form_label">Barangay</label>
                                <input type="text" class="form-control" id="edit_barangay" name="barangay" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form_label">Municipality/City</label>
                                <input type="text" class="form-control" id="edit_municipality_city" name="municipality_city" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form_label">District/Province</label>
                                <input type="text" class="form-control" id="edit_district_province" name="district_province" required>
                            </div>

                            <h6 class="text-warning mb-3 mt-4"><i class="fa fa-graduation-cap"></i> Academic Information</h6>
                            
                            <div class="form-group">
                                <label class="form_label">Highest Grade Completed</label>
                                <input type="text" class="form-control" id="edit_highest_grade_completed" name="highest_grade_completed" required>
                            </div>

                            <div class="form-group">
                                <label class="form_label">Section</label>
                                <select class="form-control" id="edit_section_id" name="section_id" required>
                                    <option value="">Select Section</option>
                                    @foreach($sections as $section)
                                        <option value="{{ $section->id }}">{{ $section->name }} ({{ $section->code }}) - {{ $section->batch }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fa fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fa fa-save"></i> Update Student
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteStudentModal" tabindex="-1" role="dialog" aria-labelledby="deleteStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteStudentModalLabel">
                    <i class="fa fa-trash"></i> Confirm Delete
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fa fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                    <h5>Are you sure you want to delete this student?</h5>
                    <p class="text-muted">Student: <strong id="delete_student_name"></strong></p>
                    <p class="text-danger"><small>This action cannot be undone and will also delete the corresponding user account.</small></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i> Cancel
                </button>
                <form id="deleteStudentForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fa fa-trash"></i> Yes, Delete
                    </button>
                </form>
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

<script>
function openEditModal(buttonElement) {
    // Get data from button attributes
    const id = buttonElement.getAttribute('data-student-id');
    const firstName = buttonElement.getAttribute('data-first-name') || '';
    const lastName = buttonElement.getAttribute('data-last-name') || '';
    const middleName = buttonElement.getAttribute('data-middle-name') || '';
    const extensionName = buttonElement.getAttribute('data-extension-name') || '';
    const contactNumber = buttonElement.getAttribute('data-contact-number') || '';
    const emailAddress = buttonElement.getAttribute('data-email-address') || '';
    const streetNo = buttonElement.getAttribute('data-street-no') || '';
    const streetAddress = buttonElement.getAttribute('data-street-address') || '';
    const barangay = buttonElement.getAttribute('data-barangay') || '';
    const municipalityCity = buttonElement.getAttribute('data-municipality-city') || '';
    const districtProvince = buttonElement.getAttribute('data-district-province') || '';
    const sex = buttonElement.getAttribute('data-sex') || '';
    const dateOfBirth = buttonElement.getAttribute('data-date-of-birth') || '';
    const age = buttonElement.getAttribute('data-age') || '';
    const civilStatus = buttonElement.getAttribute('data-civil-status') || '';
    const highestGradeCompleted = buttonElement.getAttribute('data-highest-grade-completed') || '';
    const nationality = buttonElement.getAttribute('data-nationality') || 'Filipino';
    const sectionId = buttonElement.getAttribute('data-section-id') || '';
    
    // Set form action
    const updateUrl = "{{ route('student-manage.update', ':id') }}".replace(':id', id);
    document.getElementById('editStudentForm').action = updateUrl;
    
    // Fill form fields
    document.getElementById('edit_first_name').value = firstName;
    document.getElementById('edit_last_name').value = lastName;
    document.getElementById('edit_middle_name').value = middleName;
    document.getElementById('edit_extension_name').value = extensionName;
    document.getElementById('edit_contact_number').value = contactNumber;
    document.getElementById('edit_email_address').value = emailAddress;
    document.getElementById('edit_street_no').value = streetNo;
    document.getElementById('edit_street_address').value = streetAddress;
    document.getElementById('edit_barangay').value = barangay;
    document.getElementById('edit_municipality_city').value = municipalityCity;
    document.getElementById('edit_district_province').value = districtProvince;
    document.getElementById('edit_sex').value = sex;
    document.getElementById('edit_date_of_birth').value = dateOfBirth;
    document.getElementById('edit_age').value = age;
    document.getElementById('edit_civil_status').value = civilStatus;
    document.getElementById('edit_highest_grade_completed').value = highestGradeCompleted;
    document.getElementById('edit_nationality').value = nationality;
    document.getElementById('edit_section_id').value = sectionId;
    
    // Show modal
    $('#editStudentModal').modal('show');
}

function confirmDelete(id, studentName) {
    // Set form action
    const deleteUrl = "{{ route('student-manage.destroy', ':id') }}".replace(':id', id);
    document.getElementById('deleteStudentForm').action = deleteUrl;
    
    // Set student name in modal
    document.getElementById('delete_student_name').textContent = studentName;
    
    // Show modal
    $('#deleteStudentModal').modal('show');
}
function openEditModal(buttonElement) {
    // Get data from button attributes
    const id = buttonElement.getAttribute('data-student-id');
    const firstName = buttonElement.getAttribute('data-first-name') || '';
    const lastName = buttonElement.getAttribute('data-last-name') || '';
    const middleName = buttonElement.getAttribute('data-middle-name') || '';
    const extensionName = buttonElement.getAttribute('data-extension-name') || '';
    const contactNumber = buttonElement.getAttribute('data-contact-number') || '';
    const emailAddress = buttonElement.getAttribute('data-email-address') || '';
    const streetNo = buttonElement.getAttribute('data-street-no') || '';
    const streetAddress = buttonElement.getAttribute('data-street-address') || '';
    const barangay = buttonElement.getAttribute('data-barangay') || '';
    const municipalityCity = buttonElement.getAttribute('data-municipality-city') || '';
    const districtProvince = buttonElement.getAttribute('data-district-province') || '';
    const sex = buttonElement.getAttribute('data-sex') || '';
    const dateOfBirth = buttonElement.getAttribute('data-date-of-birth') || '';
    const age = buttonElement.getAttribute('data-age') || '';
    const civilStatus = buttonElement.getAttribute('data-civil-status') || '';
    const highestGradeCompleted = buttonElement.getAttribute('data-highest-grade-completed') || '';
    const nationality = buttonElement.getAttribute('data-nationality') || 'Filipino';
    const sectionId = buttonElement.getAttribute('data-section-id') || '';
    
    // Set form action using Laravel URL helper
    document.getElementById('editStudentForm').action = "{{ url('/admin/student-manage') }}/" + id;
    
    // Fill form fields
    document.getElementById('edit_first_name').value = firstName;
    document.getElementById('edit_last_name').value = lastName;
    document.getElementById('edit_middle_name').value = middleName;
    document.getElementById('edit_extension_name').value = extensionName;
    document.getElementById('edit_contact_number').value = contactNumber;
    document.getElementById('edit_email_address').value = emailAddress;
    document.getElementById('edit_street_no').value = streetNo;
    document.getElementById('edit_street_address').value = streetAddress;
    document.getElementById('edit_barangay').value = barangay;
    document.getElementById('edit_municipality_city').value = municipalityCity;
    document.getElementById('edit_district_province').value = districtProvince;
    document.getElementById('edit_sex').value = sex;
    document.getElementById('edit_date_of_birth').value = dateOfBirth;
    document.getElementById('edit_age').value = age;
    document.getElementById('edit_civil_status').value = civilStatus;
    document.getElementById('edit_highest_grade_completed').value = highestGradeCompleted;
    document.getElementById('edit_nationality').value = nationality;
    document.getElementById('edit_section_id').value = sectionId;
    
    // Show modal
    $('#editStudentModal').modal('show');
}

function confirmDelete(id, studentName) {
    // Set form action using Laravel URL helper
    document.getElementById('deleteStudentForm').action = "{{ url('/admin/student-manage') }}/" + id;
    
    // Set student name in modal
    document.getElementById('delete_student_name').textContent = studentName;
    
    // Show modal
    $('#deleteStudentModal').modal('show');
}

// Auto-calculate age based on date of birth
$(document).ready(function() {
    $('#edit_date_of_birth').on('change', function() {
        const birthDate = new Date(this.value);
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }
        
        if (age >= 0 && age <= 150) {
            $('#edit_age').val(age);
        }
    });

    // Handle form submission - add loading state and error handling
    $('#editStudentForm').on('submit', function(e) {
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        
        // Show loading state
        submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Updating...').prop('disabled', true);
        
        // Reset to original state after 30 seconds (in case of timeout)
        setTimeout(function() {
            submitBtn.html(originalText).prop('disabled', false);
        }, 30000);
    });
});
</script>
@endsection