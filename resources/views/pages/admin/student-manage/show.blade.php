@extends('pages.admin.layout')

@section('custom-css')
<style>
.badge-pink {
    background-color: #e91e63;
    color: white;
}
.card-header h5 {
    margin: 0;
}
.table-borderless td {
    border: none;
    padding: 0.5rem 0;
}
.table-borderless td:first-child {
    width: 40%;
}
</style>
@endsection

@section('content')
        {{-- Page Title --}}
            <div class="row column_title">
                <div class="col-md-12">
                    <div class="page_title">
                        <h2>Student Details</h2>
                    </div>
                </div>
            </div>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="white_shd full margin_bottom_30">
              
                
                <div class="full padding_infor_info">
                    <div class="row">
                        <!-- Personal Information -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="fa fa-user"></i> Personal Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Full Name:</strong></td>
                                            <td>
                                                {{ $student->first_name }} 
                                                @if($student->middle_name)
                                                    {{ $student->middle_name }}
                                                @endif
                                                {{ $student->last_name }}
                                                @if($student->extension_name)
                                                    {{ $student->extension_name }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Sex:</strong></td>
                                            <td>
                                                <span class="badge {{ $student->sex === 'Male' ? 'badge-primary' : 'badge-pink' }}">
                                                    {{ $student->sex }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Date of Birth:</strong></td>
                                            <td>{{ \Carbon\Carbon::parse($student->date_of_birth)->format('F d, Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Age:</strong></td>
                                            <td>{{ $student->age }} years old</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Civil Status:</strong></td>
                                            <td>{{ $student->civil_status }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Nationality:</strong></td>
                                            <td>{{ $student->nationality }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="fa fa-phone"></i> Contact Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Contact Number:</strong></td>
                                            <td>
                                                <i class="fa fa-phone"></i> {{ $student->contact_number }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Email Address:</strong></td>
                                            <td>
                                                <i class="fa fa-envelope"></i> {{ $student->email_address }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Address Information -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0"><i class="fa fa-map-marker"></i> Address Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Street Address:</strong></td>
                                            <td>
                                                @if($student->street_no)
                                                    {{ $student->street_no }}
                                                @endif
                                                {{ $student->street_address }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Barangay:</strong></td>
                                            <td>{{ $student->barangay }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Municipality/City:</strong></td>
                                            <td>{{ $student->municipality_city }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>District/Province:</strong></td>
                                            <td>{{ $student->district_province }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Academic Information -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header bg-warning text-white">
                                    <h5 class="mb-0"><i class="fa fa-graduation-cap"></i> Academic Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Section:</strong></td>
                                            <td>
                                                <span class="badge badge-info">
                                                    {{ $student->section->name ?? 'N/A' }}
                                                </span>
                                                @if($student->section && $student->section->code)
                                                    <span class="badge badge-secondary ml-1">
                                                        {{ $student->section->code }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Batch:</strong></td>
                                            <td>
                                                @if($student->section && $student->section->batch)
                                                    <span class="badge badge-dark">
                                                        {{ $student->section->batch }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Highest Grade Completed:</strong></td>
                                            <td>{{ $student->highest_grade_completed }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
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
    
@endsection