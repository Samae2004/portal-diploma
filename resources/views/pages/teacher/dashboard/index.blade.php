@extends('pages.teacher.layout')



@section('custom-css')
<style>
.teacher-avatar {
    flex-shrink: 0;
}

.classroom-card {
    transition: transform 0.2s ease-in-out;
}

.classroom-card:hover {
    transform: translateY(-2px);
}

.card.border-left-primary {
    border-left: 4px solid #007bff !important;
}

.help-item {
    padding: 0.75rem;
    border-left: 3px solid #007bff;
    background-color: #f8f9fa;
    border-radius: 4px;
}

.btn-lg {
    padding: 1rem;
    font-size: 0.9rem;
    line-height: 1.2;
}

.btn-lg i {
    display: block;
    margin-bottom: 0.5rem;
    font-size: 1.5rem;
}

.recent-item:last-child {
    border-bottom: none !important;
}

.white_shd {
    background: #fff;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border-radius: 0.375rem;
}

.full.graph_head {
    background: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    padding: 1rem 1.5rem;
}

.full.progress_bar_inner {
    padding: 0;
}

.padding_infor_info {
    padding: 1.5rem;
}

.margin_bottom_30 {
    margin-bottom: 2rem;
}

.heading1.margin_0 h2 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
    color: #495057;
}
</style>
    
@endsection

@section('content')

<div class="midde_cont">
    <div class="container-fluid">
        <div class="row column_title">
            <div class="col-md-12">
                <div class="page_title">
                    <h2>Teacher Dashboard</h2>
                </div>
            </div>
        </div>

        <!-- Welcome Section -->
        <div class="row">
            <div class="col-md-12">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <div class="heading1 margin_0">
                            <h2><i class="fa fa-user-tie"></i> Welcome back, {{ $teacher->name }}!</h2>
                        </div>
                    </div>
                    <div class="full progress_bar_inner">
                        <div class="padding_infor_info">
                            <div class="d-flex align-items-center">
                                <div class="teacher-avatar mr-4">
                                    <i class="fa fa-user-circle fa-4x text-primary"></i>
                                </div>
                                <div>
                                    <h4 class="mb-1">{{ $teacher->name }}</h4>
                                    <p class="text-muted mb-0">{{ $teacher->email }}</p>
                                    <p class="text-muted mb-0">
                                        <i class="fa fa-calendar"></i> Member since {{ $teacher->created_at->format('F Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-md-6 col-lg-3">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <div class="heading1 margin_0 text-center">
                            <i class="fa fa-building fa-2x text-primary mb-2"></i>
                            <h3 class="text-primary">{{ $totalClassrooms }}</h3>
                            <p class="mb-0">My Classrooms</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <div class="heading1 margin_0 text-center">
                            <i class="fa fa-book fa-2x text-success mb-2"></i>
                            <h3 class="text-success">{{ $totalSubjects }}</h3>
                            <p class="mb-0">Available Subjects</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <div class="heading1 margin_0 text-center">
                            <i class="fa fa-users fa-2x text-info mb-2"></i>
                            <h3 class="text-info">0</h3>
                            <p class="mb-0">Total Students</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <div class="heading1 margin_0 text-center">
                            <i class="fa fa-tasks fa-2x text-warning mb-2"></i>
                            <h3 class="text-warning">0</h3>
                            <p class="mb-0">Assignments</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                    {{-- AL's announcements and events teacher dashboard --}}
                    <div class="row column4 graph">
                    {{-- AL's Announcements Teacher Dashboard --}}               
                        <div class="col-md-6">
                            <div class="dash_blog">
                                <div class="dash_blog_inner">
                                    <div class="dash_head">
                                        <h3>
                                            <span><i class="fa fa-comments-o"></i> Announcements</span>
                                        </h3>
                                    </div>
                                    <div class="list_cont">
                                        <p>Newest First</p>
                                    </div>
                                    @php
                                        $announcements = $announcements ?? collect();
                                        $count = $announcements->count();
                                        // show a viewport tall enough for five items; become scrollable only when there are more than 5
                                        $containerStyle = $count > 5 ? 'max-height:560px; overflow-y:auto;' : '';
                                    @endphp

                                    <div class="msg_list_main" style="{{ $containerStyle }}">
                                        @foreach ($announcements as $announcement)                    
                                        <ul class="msg_list">
                                            <li>
                                                <span>
                                                    <img src="{{ asset('template-admin/images/layout_img/msg2.png') }}" class="img-responsive" alt="#" />
                                                </span>
                                                <span>
                                                    <span class="name_user">{{ $announcement->title }}</span>
                                                    <span class="msg_user">{{ $announcement->description ?? 'No description.' }}</span>
                                                    <span class="time_ago">{{ optional($announcement->created_at)->diffForHumans() }}</span>
                                                </span>
                                            </li>
                                        </ul>
                                        @endforeach
                                    </div>
                                    <div class="read_more">
                                        {{-- <div class="center">
                                            <a class="main_bt read_bt" href="#">Read More (no functions)</a>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- AL's Announcements Teacher Dashboard End. --}}

                        <div class="col-md-6 margin_bottom_30">
                           <div class="dash_blog">
                              <div class="dash_blog_inner">
                                 <div class="dash_head">
                                    <h3><span><i class="fa fa-calendar"></i> {{ now()->format('F j, Y') }}</span></h3>
                                 </div>
                                 <div class="list_cont">
                                        <p>On-going Event: If none, then none. If there are any, then the name of the event will show </p>
                                    </div>
                                    @php
                                        $announcements = $announcements ?? collect();
                                        $count = $announcements->count();
                                        $containerStyle = $count > 5 ? 'max-height:560px; overflow-y:auto;' : '';
                                    @endphp

                                    <div class="msg_list_main" style="{{ $containerStyle }}">
                                        @foreach ($events as $event)                    
                                        <ul class="msg_list">
                                            <li>
                                                <span>
                                                    <img src="{{ asset('template-admin/images/layout_img/msg2.png') }}" class="img-responsive" alt="#" />
                                                </span>
                                                <span>
                                                    <span class="name_user">{{ $event->title }}</span>
                                                    <span class="msg_user">{{ $event->description ?? 'No description.' }}</span>
                                                    <span class="time_ago">{{ optional($event->created_at)->diffForHumans() }}</span>
                                                </span>
                                            </li>
                                        </ul>
                                        @endforeach
                                    </div>
                                 <div class="read_more">
                                    {{-- <div class="center"><a class="main_bt read_bt" href="#">Read More</a></div> --}}
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     {{-- AL's announcements and events teacher dashboard end --}}

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-md-12">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <div class="heading1 margin_0">
                            <h2><i class="fa fa-bolt"></i> Quick Actions</h2>
                        </div>
                    </div>
                    <div class="full progress_bar_inner">
                        <div class="padding_infor_info">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <a href="{{ route('teacher.create.classroom') }}" class="btn btn-primary btn-block btn-lg">
                                        <i class="fa fa-plus-circle"></i><br>
                                        Create New Classroom
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="{{ route('teacher.teacher_subjects.index') }}" class="btn btn-info btn-block btn-lg">
                                        <i class="fa fa-building"></i><br>
                                        Manage Classrooms
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="#" class="btn btn-success btn-block btn-lg">
                                        <i class="fa fa-user-plus"></i><br>
                                        Add Students
                                    </a>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <a href="#" class="btn btn-warning btn-block btn-lg">
                                        <i class="fa fa-file-archive-o"></i><br>
                                        Create Assignment
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Classrooms Section -->
        <div class="row">
            <div class="col-md-8">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <div class="heading1 margin_0">
                            <h2><i class="fa fa-chalkboard-teacher"></i> My Classrooms</h2>
                        </div>
                    </div>
                    <div class="full progress_bar_inner">
                        <div class="padding_infor_info">
                            @if($classrooms->count() > 0)
                            {{-- classroom sort --}}
                            @php
                                $classrooms = ($classrooms ?? collect())->sortByDesc('created_at')->values();
                            @endphp
                            {{-- End classroom sort --}}
                                @foreach($classrooms as $classroom)
                                    <div class="classroom-card mb-3">
                                        <div class="card border-left-primary">
                                            <div class="card-body">
                                                <div class="row align-items-center">
                                                    <div class="col-md-8">
                                                        <h5 class="card-title mb-1">
                                                            <i class="fa fa-book text-primary"></i>
                                                            {{ $classroom->subject->name }}
                                                        </h5>
                                                        @if($classroom->subject->code)
                                                            <p class="text-muted mb-1">
                                                                <strong>Code:</strong> {{ $classroom->subject->code }}
                                                            </p>
                                                        @endif
                                                        @if($classroom->subject->description)
                                                            <p class="text-muted mb-2">{{ Str::limit($classroom->subject->description, 100) }}</p>
                                                        @endif
                                                        <small class="text-muted">
                                                            <i class="fa fa-calendar"></i> Created {{ $classroom->created_at->diffForHumans() }}
                                                        </small>
                                                    </div>
                                                    <div class="col-md-4 text-right">
                                                        <a href="{{ route('teacher.show.classroom', $classroom->id) }}" class="btn btn-primary btn-sm">
                                                            <i class="fa fa-eye"></i> View Classroom
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                
                                <div class="text-center mt-3">
                                    <a href="{{ route('teacher.teacher_subjects.index') }}" class="btn btn-outline-primary">
                                        <i class="fa fa-list"></i> View All Classrooms
                                    </a>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fa fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                                    <h4 class="text-muted">No Classrooms Yet</h4>
                                    <p class="text-muted mb-3">Start by creating your first classroom to manage your subjects and students.</p>
                                    <a href="{{ route('teacher.create.classroom') }}" class="btn btn-primary">
                                        <i class="fa fa-plus"></i> Create Your First Classroom
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity / Help Section -->
            <div class="col-md-4">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <div class="heading1 margin_0">
                            <h2><i class="fa fa-question-circle"></i> Getting Started</h2>
                        </div>
                    </div>
                    <div class="full progress_bar_inner">
                        <div class="padding_infor_info">
                            <div class="help-item mb-3">
                                <h6><i class="fa fa-lightbulb text-warning"></i> Create Your First Classroom</h6>
                                <p class="text-muted small">Set up a virtual space for your subject where you can manage students and assignments.</p>
                            </div>
                            <div class="help-item mb-3">
                                <h6><i class="fa fa-users text-info"></i> Add Students</h6>
                                <p class="text-muted small">Invite students to join your classroom and start engaging with your content.</p>
                            </div>
                            <div class="help-item mb-3">
                                <h6><i class="fa fa-tasks text-success"></i> Create Assignments</h6>
                                <p class="text-muted small">Design and distribute assignments to track student progress and learning.</p>
                            </div>
                            <div class="help-item">
                                <h6><i class="fa fa-chart-line text-primary"></i> Track Progress</h6>
                                <p class="text-muted small">Monitor student performance and engagement with detailed analytics.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Classrooms -->
                @if($recentClassrooms->count() > 0)
                    <div class="white_shd full margin_bottom_30">
                        <div class="full graph_head">
                            <div class="heading1 margin_0">
                                <h2><i class="fa fa-clock"></i> Recent Activity</h2>
                            </div>
                        </div>
                        <div class="full progress_bar_inner">
                            <div class="padding_infor_info">
                                @foreach($recentClassrooms as $classroom)
                                    <div class="recent-item mb-2 pb-2 border-bottom">
                                        <h6 class="mb-1">{{ $classroom->subject->name }}</h6>
                                        <small class="text-muted">
                                            <i class="fa fa-clock"></i> {{ $classroom->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer -->
    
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
document.addEventListener('DOMContentLoaded', function() {
    // Add hover effects to classroom cards
    const classroomCards = document.querySelectorAll('.classroom-card');
    classroomCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Optional: Load dashboard stats via AJAX if needed
    // loadDashboardStats();
});

function loadDashboardStats() {
    // This function can be used to load real-time stats via AJAX
    // fetch('/teacher/dashboard/stats')
    //     .then(response => response.json())
    //     .then(data => {
    //         // Update dashboard statistics
    //     });
}
</script>
@endsection