@extends('pages.admin.layout')

@section('content')
<div class="container-fluid">
    {{-- Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Edit Student</h2>
                    <a href="{{ route('student-manage.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Back to Students
                    </a>
                </div>
            </div>
        </div>
    </div>
    {{-- end of Title --}}

    {{-- Edit Form --}}
    <div class="row">
        <div class="col-md-12">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>Student Information</h2>
                    </div>
                </div>
                <div class="full price_table padding_infor_info">
                    <form method="POST" action="{{ route('student-manage.update', $student) }}">
                        @csrf
                        @method('PUT')

                        {{-- Name Fields --}}
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                       id="first_name" name="first_name" value="{{ old('first_name', $student->first_name) }}" required>
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="middle_name" class="form-label">Middle Name</label>
                                <input type="text" class="form-control @error('middle_name') is-invalid @enderror"
                                       id="middle_name" name="middle_name" value="{{ old('middle_name', $student->middle_name) }}">
                                @error('middle_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                       id="last_name" name="last_name" value="{{ old('last_name', $student->last_name) }}" required>
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="extension_name" class="form-label">Extension Name</label>
                                <input type="text" class="form-control @error('extension_name') is-invalid @enderror"
                                       id="extension_name" name="extension_name" value="{{ old('extension_name', $student->extension_name) }}" placeholder="Jr., Sr., III">
                                @error('extension_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Contact and Email --}}
                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label for="contact_number" class="form-label">Contact Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('contact_number') is-invalid @enderror"
                                       id="contact_number" name="contact_number" value="{{ old('contact_number', $student->contact_number) }}" required>
                                @error('contact_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email_address" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email_address') is-invalid @enderror"
                                       id="email_address" name="email_address" value="{{ old('email_address', $student->email_address) }}" required>
                                @error('email_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Address Fields --}}
                        <div class="row g-3 mt-2">
                            <div class="col-md-2">
                                <label for="street_no" class="form-label">Street No.</label>
                                <input type="text" class="form-control @error('street_no') is-invalid @enderror"
                                       id="street_no" name="street_no" value="{{ old('street_no', $student->street_no) }}">
                                @error('street_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="street_address" class="form-label">Street Address <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('street_address') is-invalid @enderror"
                                       id="street_address" name="street_address" value="{{ old('street_address', $student->street_address) }}" required>
                                @error('street_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="barangay" class="form-label">Barangay <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('barangay') is-invalid @enderror"
                                       id="barangay" name="barangay" value="{{ old('barangay', $student->barangay) }}" required>
                                @error('barangay')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="municipality_city" class="form-label">Municipality/City <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('municipality_city') is-invalid @enderror"
                                       id="municipality_city" name="municipality_city" value="{{ old('municipality_city', $student->municipality_city) }}" required>
                                @error('municipality_city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label for="district_province" class="form-label">District/Province <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('district_province') is-invalid @enderror"
                                       id="district_province" name="district_province" value="{{ old('district_province', $student->district_province) }}" required>
                                @error('district_province')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="nationality" class="form-label">Nationality <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nationality') is-invalid @enderror"
                                       id="nationality" name="nationality" value="{{ old('nationality', $student->nationality) }}" required>
                                @error('nationality')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Personal Information --}}
                        <div class="row g-3 mt-2">
                            <div class="col-md-3">
                                <label for="sex" class="form-label">Sex <span class="text-danger">*</span></label>
                                <select class="form-control @error('sex') is-invalid @enderror" id="sex" name="sex" required>
                                    <option value="">Select Sex</option>
                                    <option value="Male" {{ old('sex', $student->sex) == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('sex', $student->sex) == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                                @error('sex')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="date_of_birth" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror"
                                       id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}" required>
                                @error('date_of_birth')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="age" class="form-label">Age <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('age') is-invalid @enderror"
                                       id="age" name="age" value="{{ old('age', $student->age) }}" min="1" max="150" required>
                                @error('age')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label for="civil_status" class="form-label">Civil Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('civil_status') is-invalid @enderror" id="civil_status" name="civil_status" required>
                                    <option value="">Select Status</option>
                                    <option value="Single" {{ old('civil_status', $student->civil_status) == 'Single' ? 'selected' : '' }}>Single</option>
                                    <option value="Married" {{ old('civil_status', $student->civil_status) == 'Married' ? 'selected' : '' }}>Married</option>
                                    <option value="Divorced" {{ old('civil_status', $student->civil_status) == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                    <option value="Widowed" {{ old('civil_status', $student->civil_status) == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                </select>
                                @error('civil_status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Education and Section --}}
                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label for="highest_grade_completed" class="form-label">Highest Grade Completed <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('highest_grade_completed') is-invalid @enderror"
                                       id="highest_grade_completed" name="highest_grade_completed" value="{{ old('highest_grade_completed', $student->highest_grade_completed) }}" required>
                                @error('highest_grade_completed')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="section_id" class="form-label">Section <span class="text-danger">*</span></label>
                                <select class="form-control @error('section_id') is-invalid @enderror" id="section_id" name="section_id" required>
                                    <option value="">Select Section</option>
                                    @foreach($sections as $section)
                                        <option value="{{ $section->id }}" {{ old('section_id', $student->section_id) == $section->id ? 'selected' : '' }}>
                                            {{ $section->name }} ({{ $section->batch }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('section_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Submit Buttons --}}
                        <div class="row g-3 mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('student-manage.show', $student) }}" class="btn btn-info me-2">
                                        <i class="fa fa-eye"></i> View Student
                                    </a>
                                    <a href="{{ route('student-manage.index') }}" class="btn btn-secondary me-2">
                                        <i class="fa fa-times"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save"></i> Update Student
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- end of Edit Form --}}
</div>

@push('scripts')
<script>
    // Auto-calculate age from date of birth
    document.getElementById('date_of_birth').addEventListener('change', function() {
        const dob = new Date(this.value);
        const today = new Date();
        let age = today.getFullYear() - dob.getFullYear();
        const monthDiff = today.getMonth() - dob.getMonth();

        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
            age--;
        }

        document.getElementById('age').value = age > 0 ? age : '';
    });

    // Format contact number input
    document.getElementById('contact_number').addEventListener('input', function() {
        // Remove all non-numeric characters
        let value = this.value.replace(/\D/g, '');

        // Format as Philippine mobile number if it starts with common prefixes
        if (value.length >= 10) {
            if (value.startsWith('09')) {
                // Mobile number
                value = value.substring(0, 11);
            } else if (value.startsWith('63')) {
                // International format
                value = value.substring(0, 12);
            } else {
                // Landline or other
                value = value.substring(0, 11);
            }
        }

        this.value = value;
    });
</script>
@endpush

@endsection
