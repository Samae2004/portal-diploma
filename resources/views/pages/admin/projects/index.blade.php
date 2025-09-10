@extends('pages.admin.layout')

@section('content')
    {{--1 Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
             <h2>All Projects</h2>
            </div>
        </div>
    </div>
    {{-- end of Title --}}

    {{-- Projects Content --}}
    <div class="row">
        <div class="col-md-12">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>Project Management</h2>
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
                                            <th>Description</th>
                                            <th>Created Date</th>
                                            <th>Team Members</th>
                                            <th>Status</th>
                                            <th>Progress</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Mobile App Development</td>
                                            <td>React Native mobile application for school management</td>
                                            <td>Dec 1, 2024</td>
                                            <td><span class="badge badge-info">4</span></td>
                                            <td><span class="badge badge-success">In Progress</span></td>
                                            <td><span class="badge badge-warning">75%</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
                                                <button class="btn btn-info btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Web Portal Enhancement</td>
                                            <td>Upgrade existing student portal with new features</td>
                                            <td>Nov 28, 2024</td>
                                            <td><span class="badge badge-info">3</span></td>
                                            <td><span class="badge badge-success">In Progress</span></td>
                                            <td><span class="badge badge-success">90%</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
                                                <button class="btn btn-info btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Database Migration</td>
                                            <td>Migration from MySQL to PostgreSQL database</td>
                                            <td>Nov 25, 2024</td>
                                            <td><span class="badge badge-info">2</span></td>
                                            <td><span class="badge badge-warning">Planning</span></td>
                                            <td><span class="badge badge-danger">25%</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
                                                <button class="btn btn-info btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>E-Learning Platform</td>
                                            <td>Development of online learning management system</td>
                                            <td>Nov 20, 2024</td>
                                            <td><span class="badge badge-info">6</span></td>
                                            <td><span class="badge badge-success">In Progress</span></td>
                                            <td><span class="badge badge-warning">60%</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
                                                <button class="btn btn-info btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Security Audit System</td>
                                            <td>Implementation of comprehensive security monitoring</td>
                                            <td>Nov 15, 2024</td>
                                            <td><span class="badge badge-info">2</span></td>
                                            <td><span class="badge badge-secondary">Completed</span></td>
                                            <td><span class="badge badge-success">100%</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
                                                <button class="btn btn-info btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>API Integration</td>
                                            <td>Third-party payment gateway integration</td>
                                            <td>Nov 10, 2024</td>
                                            <td><span class="badge badge-info">3</span></td>
                                            <td><span class="badge badge-success">In Progress</span></td>
                                            <td><span class="badge badge-warning">80%</span></td>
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
    {{-- End Projects Content --}}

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