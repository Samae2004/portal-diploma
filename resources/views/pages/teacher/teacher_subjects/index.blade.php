@extends('pages.teacher.layout')

@section('custom-css')
<style>
     <link rel="icon" href="images/fevicon.png" type="/template-admin/image/png" />
      <!-- bootstrap css -->
      <link rel="stylesheet" href="/template-admin/css/bootstrap.min.css" />
      <!-- site css -->
      <link rel="stylesheet" href="/template-admin/style.css" />
      <!-- responsive css -->
      <link rel="stylesheet" href="/template-admin/css/responsive.css" />
      
      <!-- select bootstrap -->
      <link rel="stylesheet" href="/template-admin/css/bootstrap-select.css" />
      <!-- scrollbar css -->
      <link rel="stylesheet" href="/template-admin/css/perfect-scrollbar.css" />
      <!-- custom css -->
      <link rel="stylesheet" href="/template-admin/css/custom.css" />
      
.classroom-card .card {
    transition: transform 0.2s ease-in-out;
}

.classroom-card .card:hover {
    transform: translateY(-5px);
}

.stats-item h3 {
    font-size: 2.5rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.empty-state i {
    opacity: 0.5;
}

.alert {
    border: none;
    border-radius: 8px;
}

.btn {
    border-radius: 6px;
}

.card {
    border-radius: 10px;
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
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

.breadcrumb {
    background-color: #f8f9fa;
    border-radius: 6px;
    padding: 12px 20px;
}

.breadcrumb-item a {
    color: #007bff;
    text-decoration: none;
}

.breadcrumb-item a:hover {
    text-decoration: underline;
}

.dropdown-toggle::after {
    margin-left: 0.255em;
}

.search-box {
    max-width: 300px;
}

.filter-tabs {
    border-bottom: 1px solid #dee2e6;
    margin-bottom: 1.5rem;
}

.filter-tabs .nav-link {
    border: none;
    color: #6c757d;
    font-weight: 500;
}

.filter-tabs .nav-link.active {
    color: #007bff;
    border-bottom: 2px solid #007bff;
}
</style>
@endsection

@section('content')

<div class="midde_cont">
    <div class="container-fluid">
        <div class="row column_title">
            <div class="col-md-12">
                <div class="page_title">
                    <h2>My Classrooms</h2>
                </div>
            </div>
        </div>

        <!-- Breadcrumb -->
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('teacher') }}">
                                <i class="fa fa-home"></i> Dashboard
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fa fa-chalkboard-teacher"></i> My Classrooms
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fa fa-exclamation-triangle"></i> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Header Section with Actions -->
        <div class="row">
            <div class="col-md-12">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <div class="heading1 margin_0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2><i class="fa fa-chalkboard-teacher"></i> Classroom Management</h2>
                                <a href="{{ route('teacher.create.classroom') }}" class="btn btn-success">
                                    <i class="fa fa-plus"></i> Create New Classroom
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="full progress_bar_inner">
                        <div class="padding_infor_info">
                            <div class="d-flex justify-content-between align-items-center mb-0">
                                <p class="mb-0 text-muted">Manage your assigned classrooms and subjects</p>
                                <!-- Search Box (Optional) -->
                                <div class="search-box">
                                    <input type="text" class="form-control" placeholder="Search classrooms..." id="searchClassrooms">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="row">
            <div class="col-md-12">
                <div class="white_shd full margin_bottom_30">
                    <div class="full graph_head">
                        <div class="heading1 margin_0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h2>Your Classrooms ({{ $classrooms->count() }})</h2>
                                <!-- Filter Tabs (Optional) -->
                                <ul class="nav nav-tabs filter-tabs" id="classroomTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" id="all-tab" data-toggle="tab" href="#all" role="tab">
                                            All ({{ $classrooms->count() }})
                                        </a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="recent-tab" data-toggle="tab" href="#recent" role="tab">
                                            Recent ({{ $classrooms->where('created_at', '>=', now()->subWeek())->count() }})
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="full progress_bar_inner">
                        <div class="padding_infor_info">
                            <!-- Tab Content -->
                            <div class="tab-content" id="classroomTabsContent">
                                <!-- All Classrooms Tab -->
                                <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                                    @if($classrooms->count() > 0)
                                        <div class="row" id="classroomsList">
                                            @foreach($classrooms as $classroom)
                                                <div class="col-md-6 col-lg-4 margin_bottom_30 classroom-item" data-name="{{ strtolower($classroom->subject->name ?? '') }}">
                                                    <div class="classroom-card h-100">
                                                        <div class="card border-0 shadow-sm h-100">
                                                            <div class="card-header bg-primary text-white">
                                                                <h5 class="card-title mb-0">
                                                                    <i class="fa fa-chalkboard-teacher"></i>
                                                                    {{ $classroom->subject->name ?? 'Unknown Subject' }}
                                                                </h5>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="mb-3">
                                                                    @if($classroom->subject->code)
                                                                        <span class="badge badge-info mb-2">{{ $classroom->subject->code }}</span>
                                                                    @endif
                                                                     @if($classroom->section)
                                                                    <span class="badge badge-secondary mb-2">{{ $classroom->section->name }}</span>
                                                                    @endif
                                                                    
                                                                </div>
                                                                <p class="card-text text-muted">
                                                                    {{ Str::limit($classroom->subject->description ?? 'No description available', 100) }}
                                                                </p>
                                                                <div class="classroom-stats mt-3">
                                                                    <small class="text-muted d-block">
                                                                        <i class="fa fa-calendar"></i>
                                                                        Created: {{ $classroom->created_at->format('M d, Y') }}
                                                                    </small>
                                                                    <small class="text-muted d-block">
                                                                        <i class="fa fa-clock"></i>
                                                                        {{ $classroom->created_at->diffForHumans() }}
                                                                    </small>
                                                                </div>
                                                            </div>
                                                            <div class="card-footer bg-transparent">
                                                                <div class="d-flex justify-content-between">
                                                                    <a href="{{ route('teacher.show.classroom', $classroom->id) }}" 
                                                                       class="btn btn-primary btn-sm">
                                                                        <i class="fa fa-eye"></i> View Classroom
                                                                    </a>
                                                                    <div class="btn-group">
                                                                        <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" 
                                                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                            <i class="fa fa-ellipsis-v"></i>
                                                                        </button>
                                                                        <div class="dropdown-menu dropdown-menu-right">
                                                                            <h6 class="dropdown-header">Classroom Actions</h6>
                                                                            <a class="dropdown-item" href="{{ route('teacher.show.classroom', $classroom->id) }}">
                                                                                <i class="fa fa-eye text-primary"></i> View Details
                                                                            </a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="#" onclick="showComingSoon('Manage Students')">
                                                                                <i class="fa fa-users text-info"></i> Manage Students
                                                                            </a>
                                                                            <a class="dropdown-item" href="#" onclick="showComingSoon('Assignments')">
                                                                                <i class="fa fa-tasks text-warning"></i> Assignments
                                                                            </a>
                                                                            <a class="dropdown-item" href="#" onclick="showComingSoon('Gradebook')">
                                                                                <i class="fa fa-chart-line text-success"></i> Gradebook
                                                                            </a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="#" onclick="showComingSoon('Settings')">
                                                                                <i class="fa fa-cog text-secondary"></i> Settings
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        @include('pages.teacher.teacher_subjects.partials.empty-state')
                                    @endif
                                </div>

                                <!-- Recent Classrooms Tab -->
                                <div class="tab-pane fade" id="recent" role="tabpanel" aria-labelledby="recent-tab">
                                    @php $recentClassrooms = $classrooms->where('created_at', '>=', now()->subWeek()) @endphp
                                    @if($recentClassrooms->count() > 0)
                                        <div class="row">
                                            @foreach($recentClassrooms as $classroom)
                                                <div class="col-md-6 col-lg-4 margin_bottom_30">
                                                    <div class="classroom-card h-100">
                                                        <div class="card border-0 shadow-sm h-100">
                                                            <div class="card-header bg-success text-white">
                                                                <h5 class="card-title mb-0">
                                                                    <i class="fa fa-chalkboard-teacher"></i>
                                                                    {{ $classroom->subject->name ?? 'Unknown Subject' }}
                                                                    <span class="badge badge-light ml-2">New</span>
                                                                </h5>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="mb-3">
                                                                    @if($classroom->subject->code)
                                                                        <span class="badge badge-info mb-2">{{ $classroom->subject->code }}</span>
                                                                    @endif
                                                                </div>
                                                                <p class="card-text text-muted">
                                                                    {{ Str::limit($classroom->subject->description ?? 'No description available', 100) }}
                                                                </p>
                                                                <div class="classroom-stats mt-3">
                                                                    <small class="text-success">
                                                                        <i class="fa fa-calendar-plus"></i>
                                                                        Created {{ $classroom->created_at->diffForHumans() }}
                                                                    </small>
                                                                </div>
                                                            </div>
                                                            <div class="card-footer bg-transparent">
                                                                <a href="{{ route('teacher.show.classroom', $classroom->id) }}" 
                                                                   class="btn btn-success btn-sm btn-block">
                                                                    <i class="fa fa-eye"></i> View Classroom
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <i class="fa fa-calendar-times fa-3x text-muted mb-3"></i>
                                            <h4 class="text-muted">No Recent Classrooms</h4>
                                            <p class="text-muted">No classrooms created in the past week.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Section -->
        @if($classrooms->count() > 0)
            <div class="row">
                <div class="col-md-4">
                    <div class="white_shd full margin_bottom_30">
                        <div class="full graph_head">
                            <div class="heading1 margin_0">
                                <h2><i class="fa fa-chart-bar"></i> Total Classrooms</h2>
                            </div>
                        </div>
                        <div class="full progress_bar_inner">
                            <div class="padding_infor_info text-center">
                                <div class="stats-item">
                                    <h3 class="text-primary">{{ $classrooms->count() }}</h3>
                                    <p class="text-muted">Active Classrooms</p>
                                    <small class="text-muted">
                                        @if($classrooms->count() > 0)
                                            Latest: {{ $classrooms->sortByDesc('created_at')->first()->created_at->diffForHumans() }}
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="white_shd full margin_bottom_30">
                        <div class="full graph_head">
                            <div class="heading1 margin_0">
                                <h2><i class="fa fa-book"></i> Unique Subjects</h2>
                            </div>
                        </div>
                        <div class="full progress_bar_inner">
                            <div class="padding_infor_info text-center">
                                <div class="stats-item">
                                    <h3 class="text-success">{{ $classrooms->unique('subject_id')->count() }}</h3>
                                    <p class="text-muted">Different Subjects</p>
                                    <small class="text-muted">Across all classrooms</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="white_shd full margin_bottom_30">
                        <div class="full graph_head">
                            <div class="heading1 margin_0">
                                <h2><i class="fa fa-clock"></i> This Week</h2>
                            </div>
                        </div>
                        <div class="full progress_bar_inner">
                            <div class="padding_infor_info text-center">
                                <div class="stats-item">
                                    <h3 class="text-info">{{ $classrooms->where('created_at', '>=', now()->subWeek())->count() }}</h3>
                                    <p class="text-muted">New This Week</p>
                                    <small class="text-muted">Recently created</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

  
</div>

<!-- Empty State Partial (create this file if it doesn't exist) -->
@if($classrooms->count() == 0)
    <div style="display: none;">
        <!-- This will be moved to partials/empty-state.blade.php -->
        <div class="text-center py-5" id="emptyStateTemplate">
            <div class="empty-state">
                <i class="fa fa-chalkboard-teacher fa-5x text-muted mb-3"></i>
                <h3 class="text-muted">No Classrooms Yet</h3>
                <p class="text-muted mb-4">You haven't created any classrooms yet. Get started by creating your first classroom.</p>
                <a href="{{ route('teacher.create.classroom') }}" class="btn btn-primary btn-lg">
                    <i class="fa fa-plus"></i> Create Your First Classroom
                </a>
                <div class="mt-4">
                    <h5 class="text-muted">Need Help?</h5>
                    <p class="text-muted small">A classroom is where you manage a specific subject, add students, create assignments, and track progress.</p>
                </div>
            </div>
        </div>
    </div>
@endif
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
    // Auto-dismiss alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert.classList.contains('fade')) {
                $(alert).alert('close');
            }
        }, 5000);
    });

    // Search functionality
    const searchInput = document.getElementById('searchClassrooms');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const classroomItems = document.querySelectorAll('.classroom-item');
            
            classroomItems.forEach(item => {
                const classroomName = item.dataset.name;
                if (classroomName.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });

            // Update results count
            const visibleItems = document.querySelectorAll('.classroom-item[style="display: block"], .classroom-item:not([style])').length;
            const totalItems = classroomItems.length;
            
            if (searchTerm) {
                console.log(`Showing ${visibleItems} of ${totalItems} classrooms`);
            }
        });
    }

    // Add smooth hover effects
    const classroomCards = document.querySelectorAll('.classroom-card');
    classroomCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.querySelector('.card').style.transform = 'translateY(-5px)';
            this.querySelector('.card').style.boxShadow = '0 0.5rem 1rem rgba(0, 0, 0, 0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.querySelector('.card').style.transform = 'translateY(0)';
            this.querySelector('.card').style.boxShadow = '0 0.125rem 0.25rem rgba(0, 0, 0, 0.075)';
        });
    });
});

// Function for placeholder features
function showComingSoon(feature) {
    alert(`${feature} feature is coming soon! This will be available in a future update.`);
}

// Optional: Add loading states for future AJAX operations
function showLoading() {
    // Add loading spinner or overlay
}

function hideLoading() {
    // Remove loading spinner or overlay
}
</script>
@endsection