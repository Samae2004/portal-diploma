@extends('pages.admin.layout')

@section('content')
    {{--1 Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
             <h2>Project Details</h2>
            </div>
        </div>
    </div>
    {{-- end of Title --}}

    {{-- Project Details Content --}}
    <div class="row">
        <!-- Project Overview -->
        <div class="col-md-8">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>E-Commerce Website Project</h2>
                    </div>
                </div>
                <div class="full price_table padding_infor_info">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="project-details">
                                <h4>Project Description</h4>
                                <p>A comprehensive e-commerce platform built with Laravel and Vue.js, featuring user authentication, product catalog, shopping cart, payment integration, and admin dashboard. This project aims to provide a complete online shopping experience with modern web technologies.</p>
                                
                                <h4>Project Objectives</h4>
                                <ul>
                                    <li>Develop a responsive e-commerce website</li>
                                    <li>Implement secure payment processing</li>
                                    <li>Create admin panel for inventory management</li>
                                    <li>Optimize for mobile devices</li>
                                    <li>Implement SEO best practices</li>
                                </ul>

                                <h4>Technologies Used</h4>
                                <div class="tech-stack">
                                    <span class="badge badge-primary mr-2">Laravel</span>
                                    <span class="badge badge-success mr-2">Vue.js</span>
                                    <span class="badge badge-info mr-2">MySQL</span>
                                    <span class="badge badge-warning mr-2">Bootstrap</span>
                                    <span class="badge badge-danger mr-2">Stripe API</span>
                                    <span class="badge badge-secondary mr-2">Redis</span>
                                </div>

                                <h4 class="mt-4">Project Timeline</h4>
                                <div class="timeline">
                                    <div class="timeline-item">
                                        <span class="badge badge-success">Completed</span>
                                        <strong>Phase 1:</strong> Requirements Analysis & Design (Week 1-2)
                                    </div>
                                    <div class="timeline-item">
                                        <span class="badge badge-success">Completed</span>
                                        <strong>Phase 2:</strong> Backend Development (Week 3-6)
                                    </div>
                                    <div class="timeline-item">
                                        <span class="badge badge-success">Completed</span>
                                        <strong>Phase 3:</strong> Frontend Development (Week 7-10)
                                    </div>
                                    <div class="timeline-item">
                                        <span class="badge badge-warning">In Progress</span>
                                        <strong>Phase 4:</strong> Testing & Deployment (Week 11-12)
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Project Info Sidebar -->
        <div class="col-md-4">
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>Project Information</h2>
                    </div>
                </div>
                <div class="full price_table padding_infor_info">
                    <table class="table table-borderless">
                        <tr>
                            <th>Status:</th>
                            <td><span class="badge badge-success">In Progress</span></td>
                        </tr>
                        <tr>
                            <th>Priority:</th>
                            <td><span class="badge badge-danger">High</span></td>
                        </tr>
                        <tr>
                            <th>Progress:</th>
                            <td>
                                <div class="progress">
                                    <div class="progress-bar bg-success" style="width: 85%">85%</div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th>Start Date:</th>
                            <td>Oct 1, 2024</td>
                        </tr>
                        <tr>
                            <th>End Date:</th>
                            <td>Dec 15, 2024</td>
                        </tr>
                        <tr>
                            <th>Team Leader:</th>
                            <td>Alice Johnson</td>
                        </tr>
                        <tr>
                            <th>Team Size:</th>
                            <td>5 Members</td>
                        </tr>
                        <tr>
                            <th>Budget:</th>
                            <td>$15,000</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Team Members -->
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>Team Members</h2>
                    </div>
                </div>
                <div class="full price_table padding_infor_info">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <strong>Alice Johnson</strong> - Team Leader
                            <br><small class="text-muted">Full Stack Developer</small>
                        </li>
                        <li class="mb-2">
                            <strong>Bob Martinez</strong> - Backend Developer
                            <br><small class="text-muted">Laravel Specialist</small>
                        </li>
                        <li class="mb-2">
                            <strong>Carol Davis</strong> - Frontend Developer
                            <br><small class="text-muted">Vue.js Expert</small>
                        </li>
                        <li class="mb-2">
                            <strong>David Wilson</strong> - UI/UX Designer
                            <br><small class="text-muted">Design Lead</small>
                        </li>
                        <li class="mb-2">
                            <strong>Eva Rodriguez</strong> - Quality Assurance
                            <br><small class="text-muted">Testing Specialist</small>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Project Actions -->
            <div class="white_shd full margin_bottom_30">
                <div class="full graph_head">
                    <div class="heading1 margin_0">
                        <h2>Actions</h2>
                    </div>
                </div>
                <div class="full price_table padding_infor_info">
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary btn-block">Edit Project</button>
                        <button class="btn btn-success btn-block">Mark Complete</button>
                        <button class="btn btn-info btn-block">View Files</button>
                        <button class="btn btn-warning btn-block">Generate Report</button>
                        <button class="btn btn-danger btn-block">Delete Project</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End Project Details Content --}}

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

<style>
.project-details h4 {
    color: #333;
    margin-top: 20px;
    margin-bottom: 10px;
}

.tech-stack {
    margin-bottom: 20px;
}

.timeline-item {
    padding: 10px 0;
    border-left: 3px solid #dee2e6;
    padding-left: 15px;
    margin-bottom: 10px;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.d-grid .btn {
    margin-bottom: 10px;
}
</style>
@endsection