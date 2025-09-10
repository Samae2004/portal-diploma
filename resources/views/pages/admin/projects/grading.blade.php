@extends('pages.admin.layout')

@section('content')
    {{--1 Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
             <h2>Project Grading</h2>
            </div>
        </div>
    </div>
    {{-- end of Title --}}

    {{-- Project Grading Content --}}
    <div class="row">
        <div class="col-md-12">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>Project Assessment & Grading</h2>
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
                                            <th>Team Leader</th>
                                            <th>Completion Date</th>
                                            <th>Current Grade</th>
                                            <th>Progress Score</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>E-Commerce Website</td>
                                            <td>Alice Johnson</td>
                                            <td>Dec 1, 2024</td>
                                            <td><span class="badge badge-success">A (95%)</span></td>
                                            <td><span class="badge badge-info">98%</span></td>
                                            <td><span class="badge badge-success">Graded</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit Grade</button>
                                                <button class="btn btn-info btn-xs">View Project</button>
                                                <button class="btn btn-warning btn-xs">Feedback</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Inventory Management</td>
                                            <td>Bob Martinez</td>
                                            <td>Nov 30, 2024</td>
                                            <td><span class="badge badge-warning">Pending</span></td>
                                            <td><span class="badge badge-success">100%</span></td>
                                            <td><span class="badge badge-warning">Ready for Grading</span></td>
                                            <td>
                                                <button class="btn btn-success btn-xs">Grade Now</button>
                                                <button class="btn btn-info btn-xs">View Project</button>
                                                <button class="btn btn-secondary btn-xs">Preview</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Social Media Dashboard</td>
                                            <td>Carol Davis</td>
                                            <td>Nov 28, 2024</td>
                                            <td><span class="badge badge-success">B+ (88%)</span></td>
                                            <td><span class="badge badge-success">95%</span></td>
                                            <td><span class="badge badge-success">Graded</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit Grade</button>
                                                <button class="btn btn-info btn-xs">View Project</button>
                                                <button class="btn btn-warning btn-xs">Feedback</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Task Management App</td>
                                            <td>Daniel Wilson</td>
                                            <td>Nov 25, 2024</td>
                                            <td><span class="badge badge-warning">Pending</span></td>
                                            <td><span class="badge badge-warning">85%</span></td>
                                            <td><span class="badge badge-info">In Review</span></td>
                                            <td>
                                                <button class="btn btn-success btn-xs">Grade Now</button>
                                                <button class="btn btn-info btn-xs">View Project</button>
                                                <button class="btn btn-secondary btn-xs">Preview</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Hotel Booking System</td>
                                            <td>Eva Rodriguez</td>
                                            <td>Nov 22, 2024</td>
                                            <td><span class="badge badge-success">A- (92%)</span></td>
                                            <td><span class="badge badge-success">100%</span></td>
                                            <td><span class="badge badge-success">Graded</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit Grade</button>
                                                <button class="btn btn-info btn-xs">View Project</button>
                                                <button class="btn btn-warning btn-xs">Feedback</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Event Planning Portal</td>
                                            <td>Frank Thompson</td>
                                            <td>Nov 20, 2024</td>
                                            <td><span class="badge badge-danger">C+ (78%)</span></td>
                                            <td><span class="badge badge-warning">90%</span></td>
                                            <td><span class="badge badge-success">Graded</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit Grade</button>
                                                <button class="btn btn-info btn-xs">View Project</button>
                                                <button class="btn btn-warning btn-xs">Feedback</button>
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
    {{-- End Project Grading Content --}}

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
                