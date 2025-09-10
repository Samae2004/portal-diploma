@extends('pages.admin.layout')

@section('content')
    {{--1 Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
             <h2>Project Files</h2>
            </div>
        </div>
    </div>
    {{-- end of Title --}}

    {{-- Project Files Content --}}
    <div class="row">
        <div class="col-md-12">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>Project File Management</h2>
                    </div>
                </div>
                <div class="full price_table padding_infor_info">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="table-responsive-sm">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>File Name</th>
                                            <th>Project</th>
                                            <th>File Type</th>
                                            <th>Size</th>
                                            <th>Uploaded By</th>
                                            <th>Upload Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>project-documentation.pdf</td>
                                            <td>E-Commerce Website</td>
                                            <td><span class="badge badge-danger">PDF</span></td>
                                            <td>2.5 MB</td>
                                            <td>Alice Johnson</td>
                                            <td>Dec 1, 2024</td>
                                            <td>
                                                <button class="btn btn-info btn-xs">Download</button>
                                                <button class="btn btn-primary btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>source-code.zip</td>
                                            <td>Inventory Management</td>
                                            <td><span class="badge badge-warning">ZIP</span></td>
                                            <td>15.8 MB</td>
                                            <td>Bob Martinez</td>
                                            <td>Nov 30, 2024</td>
                                            <td>
                                                <button class="btn btn-info btn-xs">Download</button>
                                                <button class="btn btn-primary btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>database-schema.sql</td>
                                            <td>Social Media Dashboard</td>
                                            <td><span class="badge badge-info">SQL</span></td>
                                            <td>567 KB</td>
                                            <td>Carol Davis</td>
                                            <td>Nov 28, 2024</td>
                                            <td>
                                                <button class="btn btn-info btn-xs">Download</button>
                                                <button class="btn btn-primary btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>wireframes.png</td>
                                            <td>Task Management App</td>
                                            <td><span class="badge badge-success">IMAGE</span></td>
                                            <td>1.2 MB</td>
                                            <td>Daniel Wilson</td>
                                            <td>Nov 25, 2024</td>
                                            <td>
                                                <button class="btn btn-info btn-xs">Download</button>
                                                <button class="btn btn-primary btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>presentation.pptx</td>
                                            <td>Hotel Booking System</td>
                                            <td><span class="badge badge-primary">PPTX</span></td>
                                            <td>8.3 MB</td>
                                            <td>Eva Rodriguez</td>
                                            <td>Nov 22, 2024</td>
                                            <td>
                                                <button class="btn btn-info btn-xs">Download</button>
                                                <button class="btn btn-primary btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>requirements.docx</td>
                                            <td>Event Planning Portal</td>
                                            <td><span class="badge badge-secondary">DOCX</span></td>
                                            <td>945 KB</td>
                                            <td>Frank Thompson</td>
                                            <td>Nov 20, 2024</td>
                                            <td>
                                                <button class="btn btn-info btn-xs">Download</button>
                                                <button class="btn btn-primary btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>test-results.xlsx</td>
                                            <td>Mobile App Development</td>
                                            <td><span class="badge badge-success">XLSX</span></td>
                                            <td>2.1 MB</td>
                                            <td>Grace Lee</td>
                                            <td>Nov 18, 2024</td>
                                            <td>
                                                <button class="btn btn-info btn-xs">Download</button>
                                                <button class="btn btn-primary btn-xs">View</button>
                                                <button class="btn btn-danger btn-xs">Delete</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>api-documentation.md</td>
                                            <td>Web Portal Enhancement</td>
                                            <td><span class="badge badge-dark">MD</span></td>
                                            <td>156 KB</td>
                                            <td>Henry Kim</td>
                                            <td>Nov 15, 2024</td>
                                            <td>
                                                <button class="btn btn-info btn-xs">Download</button>
                                                <button class="btn btn-primary btn-xs">View</button>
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
    {{-- End Project Files Content --}}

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