@extends('pages.admin.layout')

@section('content')
    {{--1 Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
             <h2>Pending Approvals</h2>
            </div>
        </div>
    </div>
    {{-- end of Title --}}

    {{-- Pending Approvals Content --}}
    <div class="row">
        <div class="col-md-12">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>Projects Awaiting Approval</h2>
                    </div>
                </div>
                <div class="full price_table padding_infor_info">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="table-responsive-sm">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Project Title</th>
                                            <th>Submitted By</th>
                                            <th>Submission Date</th>
                                            <th>Priority</th>
                                            <th>Team Size</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Student Portal Redesign</td>
                                            <td>John Doe</td>
                                            <td>Dec 1, 2024</td>
                                            <td><span class="badge badge-danger">High</span></td>
                                            <td><span class="badge badge-info">5</span></td>
                                            <td><span class="badge badge-warning">Pending Review</span></td>
                                            <td>
                                                <button class="btn btn-success btn-xs">Approve</button>
                                                <button class="btn btn-danger btn-xs">Reject</button>
                                                <button class="btn btn-info btn-xs">View Details</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Library Management System</td>
                                            <td>Jane Smith</td>
                                            <td>Nov 30, 2024</td>
                                            <td><span class="badge badge-warning">Medium</span></td>
                                            <td><span class="badge badge-info">3</span></td>
                                            <td><span class="badge badge-warning">Pending Review</span></td>
                                            <td>
                                                <button class="btn btn-success btn-xs">Approve</button>
                                                <button class="btn btn-danger btn-xs">Reject</button>
                                                <button class="btn btn-info btn-xs">View Details</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Attendance Tracking App</td>
                                            <td>Mike Johnson</td>
                                            <td>Nov 28, 2024</td>
                                            <td><span class="badge badge-success">Low</span></td>
                                            <td><span class="badge badge-info">2</span></td>
                                            <td><span class="badge badge-info">Under Review</span></td>
                                            <td>
                                                <button class="btn btn-success btn-xs">Approve</button>
                                                <button class="btn btn-danger btn-xs">Reject</button>
                                                <button class="btn btn-info btn-xs">View Details</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Exam Scheduling System</td>
                                            <td>Sarah Wilson</td>
                                            <td>Nov 25, 2024</td>
                                            <td><span class="badge badge-danger">Critical</span></td>
                                            <td><span class="badge badge-info">4</span></td>
                                            <td><span class="badge badge-warning">Pending Review</span></td>
                                            <td>
                                                <button class="btn btn-success btn-xs">Approve</button>
                                                <button class="btn btn-danger btn-xs">Reject</button>
                                                <button class="btn btn-info btn-xs">View Details</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Grade Management Portal</td>
                                            <td>David Brown</td>
                                            <td>Nov 22, 2024</td>
                                            <td><span class="badge badge-warning">Medium</span></td>
                                            <td><span class="badge badge-info">3</span></td>
                                            <td><span class="badge badge-warning">Pending Review</span></td>
                                            <td>
                                                <button class="btn btn-success btn-xs">Approve</button>
                                                <button class="btn btn-danger btn-xs">Reject</button>
                                                <button class="btn btn-info btn-xs">View Details</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Communication Platform</td>
                                            <td>Lisa Garcia</td>
                                            <td>Nov 20, 2024</td>
                                            <td><span class="badge badge-danger">High</span></td>
                                            <td><span class="badge badge-info">6</span></td>
                                            <td><span class="badge badge-info">Under Review</span></td>
                                            <td>
                                                <button class="btn btn-success btn-xs">Approve</button>
                                                <button class="btn btn-danger btn-xs">Reject</button>
                                                <button class="btn btn-info btn-xs">View Details</button>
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
    {{-- End Pending Approvals Content --}}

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