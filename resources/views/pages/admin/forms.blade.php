@extends('pages.admin.layout')


@section('content')
    {{--1 Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
             <h2>Forms</h2>
            </div>
        </div>
    </div>
    {{-- end of Title --}}





    {{-- Forms Content --}}
    <div class="row">
        <div class="col-md-12">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>Forms Management</h2>
                    </div>
                </div>
                <div class="full price_table padding_infor_info">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="table-responsive-sm">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Form Title</th>
                                            <th>Description</th>
                                            <th>Created Date</th>
                                            <th>Submissions</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Student Registration Form</td>
                                            <td>New student enrollment application</td>
                                            <td>Dec 1, 2024</td>
                                            <td><span class="badge badge-info">45</span></td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
                                                <button class="btn btn-info btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Course Evaluation</td>
                                            <td>End of semester course feedback</td>
                                            <td>Nov 28, 2024</td>
                                            <td><span class="badge badge-info">128</span></td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
                                                <button class="btn btn-info btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Leave Application</td>
                                            <td>Staff leave request form</td>
                                            <td>Nov 25, 2024</td>
                                            <td><span class="badge badge-info">12</span></td>
                                            <td><span class="badge badge-warning">Draft</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
                                                <button class="btn btn-info btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Scholarship Application</td>
                                            <td>Financial aid and scholarship request</td>
                                            <td>Nov 20, 2024</td>
                                            <td><span class="badge badge-info">67</span></td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
                                                <button class="btn btn-info btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Complaint Form</td>
                                            <td>Student and staff complaint submission</td>
                                            <td>Nov 15, 2024</td>
                                            <td><span class="badge badge-info">8</span></td>
                                            <td><span class="badge badge-secondary">Closed</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
                                                <button class="btn btn-info btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Event Registration</td>
                                            <td>Registration for upcoming school events</td>
                                            <td>Nov 10, 2024</td>
                                            <td><span class="badge badge-info">234</span></td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
                                                <button class="btn btn-info btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End Forms Content --}}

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



{{-- Content Management Script --}}
<script>
    // Keep Content Management menu open when on announcements page
    document.addEventListener('DOMContentLoaded', function() {
        // Find the Content Management collapse element
        const contentManagementCollapse = document.getElementById('contentManagement');
        
        if (contentManagementCollapse) {
            // Add Bootstrap's 'show' class to keep it expanded
            contentManagementCollapse.classList.add('show');
            
            // Find the parent li element and add 'active' class
            const parentLi = contentManagementCollapse.closest('li');
            if (parentLi) {
                parentLi.classList.add('active');
            }
            
            // Find the toggle link and set aria-expanded to true
            const toggleLink = document.querySelector('[data-toggle="collapse"][href="#contentManagement"]');
            if (toggleLink) {
                toggleLink.setAttribute('aria-expanded', 'true');
            }
        }
    });
</script>
{{-- Content Management Script --}}


@endsection