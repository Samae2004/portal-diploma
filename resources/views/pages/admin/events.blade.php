@extends('pages.admin.layout')

@section('content')

    {{--1 Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
             <h2>Events</h2>
            </div>
        </div>
    </div>
    {{-- end of Title --}}



    
    {{-- Events Content --}}
    <div class="row">
        <div class="col-md-12">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>Events Management</h2>
                    </div>
                </div>
                <div class="full price_table padding_infor_info">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="table-responsive-sm">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Event Title</th>
                                            <th>Date</th>
                                            <th>Location</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Annual School Meeting</td>
                                            <td>Dec 25, 2024</td>
                                            <td>Main Auditorium</td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Science Fair</td>
                                            <td>Jan 15, 2025</td>
                                            <td>Science Building</td>
                                            <td><span class="badge badge-warning">Upcoming</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Graduation Ceremony</td>
                                            <td>Mar 20, 2025</td>
                                            <td>Main Campus</td>
                                            <td><span class="badge badge-info">Planned</span></td>
                                            <td>
                                                <button class="btn btn-primary btn-xs">Edit</button>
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
    {{-- End Events Content --}}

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
@parent
@endsection