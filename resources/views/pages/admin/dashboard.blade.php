@extends('pages.admin.layout')
@section('custom-css')
    <!-- Bootstrap 4 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Event color classes */
        .event-1 { background-color: #274c43; color: white; }
        .event-2 { background-color: #007bff; color: white; }
        .event-3 { background-color: #6f42c1; color: white; }
        .event-4 { background-color: #dc3545; color: white; }
        .event-5 { background-color: #ffc107; color: black; }
        .event-6 { background-color: #6c757d; color: white; }
        
        /* Announcement color classes with distinct styling */
        .announcement-1 { background-color: #20c997; color: white; border-left: 3px solid #17a2b8; }
        .announcement-2 { background-color: #fd7e14; color: white; border-left: 3px solid #dc3545; }
        .announcement-3 { background-color: #e83e8c; color: white; border-left: 3px solid #6f42c1; }
        .announcement-4 { background-color: #17a2b8; color: white; border-left: 3px solid #007bff; }
        .announcement-5 { background-color: #28a745; color: white; border-left: 3px solid #20c997; }
        
        .calendar-item {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 11px;
            margin-bottom: 1px;
            cursor: pointer;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            position: relative;
        }
        
        .calendar-item:hover {
            opacity: 0.8;
            transform: scale(1.02);
            transition: all 0.2s ease;
        }
        
        /* Item type icons */
        .calendar-item::before {
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            margin-right: 4px;
            font-size: 10px;
        }
        
        .calendar-item.event::before {
            content: "\f073"; /* calendar icon */
        }
        
        .calendar-item.announcement::before {
            content: "\f0a1"; /* bullhorn icon */
        }
        
        /* Multi-day item styling */
        .calendar-item.multiday {
            border-left: 3px solid;
        }
        
        .item-start { border-radius: 3px 0 0 3px; }
        .item-end { border-radius: 0 3px 3px 0; }
        .item-middle { border-radius: 0; }
        .item-single { border-radius: 3px; }
        
        /* Priority indicators */
        .priority-high { box-shadow: 0 0 0 2px #dc3545; }
        .priority-medium { box-shadow: 0 0 0 2px #ffc107; }
        .priority-low { box-shadow: 0 0 0 2px #28a745; }
        
        /* Bootstrap 4 custom alert positioning */
        .alert-custom {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        /* Calendar specific styles */
        .calendar-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        
        .calendar-tools {
            margin-bottom: 20px;
        }
        
        .calendar-heading {
            font-size: 1.8rem;
            font-weight: bold;
            color: #6b6969;
        }
        
        .month {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .month th, .month td {
            padding: 8px;
            text-align: left;
            vertical-align: top;
            border: 1px solid #dee2e6;
            height: 120px;
            width: 14.28%;
        }
        
        .month th {
            background-color: #274C43;
            color: white;
            height: auto;
            text-align: center;
            font-weight: bold;
        }
        
        .today {
            background-color: #e3f2fd;
        }
        
        .disabled {
            color: #6c757d;
            background-color: #f8f9fa;
        }
        
        .day-field-wrapper {
            position: relative;
        }
        
        .day-field {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .items-wrapper {
            max-height: 80px;
            overflow-y: auto;
        }
        
        /* Scrollbar styling */
        .items-wrapper::-webkit-scrollbar {
            width: 4px;
        }
        
        .items-wrapper::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .items-wrapper::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }
        
        .items-wrapper::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        .btn-custom {
            border-radius: 20px;
            font-weight: 500;
            background-color: #274C43;
        }
        
        /* Legend styles */
        .legend {
            background: #f8f9fa;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
        }
        
        .legend-item {
            display: inline-flex;
            align-items: center;
            margin-right: 20px;
            margin-bottom: 8px;
        }
        
        .legend-color {
            width: 16px;
            height: 16px;
            border-radius: 3px;
            margin-right: 8px;
        }
        
        /* Item count indicator */
        .more-items {
            background-color: #6c757d !important;
            color: white !important;
            text-align: center;
            font-weight: bold;
        }
        
        /* Badge styling */
        .badge-type {
            font-size: 0.75em;
            padding: 0.3em 0.6em;
        }
        
        .priority-badge {
            font-size: 0.7em;
            padding: 0.2em 0.4em;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .month th, .month td {
                padding: 4px;
                height: 100px;
                font-size: 0.85rem;
            }
            
            .calendar-item {
                font-size: 10px;
                padding: 1px 4px;
            }
            
            .calendar-heading {
                font-size: 1.4rem;
            }
            
            .legend-item {
                margin-right: 10px;
                margin-bottom: 5px;
            }
        }
    </style>
@endsection

@section('content')
 <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
                <h2>Admin Dashboard</h2>
            </div>
        </div>
    </div>
    



    {{-- Calendar Container --}}
    <div class="container-fluid mt-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-11 col-xl-10">
       
              <div class="row column1">
    <div class="col-md-12">
            <div class="page_title">
                <h2>Users</h2>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="full counter_section margin_bottom_30">
                <div class="couter_icon">
                    <div>
                        <i class="fa fa-users yellow_color"></i>
                    </div>
                </div>
                
                <div class="counter_no">
                    
                    <div>
                        <p class="total_no">{{ $totalUsers }}</p>
                        <p class="head_couter">Total Users</p>
                    </div>
                </div>
            </div>
        </div>
        {{-- <div class="col-md-6 col-lg-3">
            <div class="full counter_section margin_bottom_30">
                <div class="couter_icon">
                    <div>
                        <i class="fa fa-user blue1_color"></i>
                    </div>
                </div>
                <div class="counter_no">
                    <div>
                       <p class="total_no">{{ $adminCount }}</p> 
                        <p class="head_couter">Admins</p>
                    </div>
                </div>
            </div>
        </div> --}}
        <div class="col-md-6 col-lg-3">
            <div class="full counter_section margin_bottom_30">
                <div class="couter_icon">
                    <div>
                        <i class="fa fa-user green_color"></i>
                    </div>
                </div>
                <div class="counter_no">
                    <div>
                       <p class="total_no">{{ $teacherCount }}</p>
                        <p class="head_couter">Teachers</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="full counter_section margin_bottom_30">
                <div class="couter_icon">
                    <div>
                        <i class="fa fa-graduation-cap red_color"></i>
                    </div>
                </div>
                <div class="counter_no">
                    <div>
                        <p class="total_no">{{ $studentCount }}</p>
                        <p class="head_couter">Students</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

  <div class="row column1">
    <div class="col-md-12">
            <div class="page_title">
                <h2>Upcoming Events and Announcements</h2>
            </div>

                <!-- Legend -->
                {{-- <div class="legend">
                    <div class="d-flex flex-wrap align-items-center">
                        <span class="font-weight-bold mr-3">Legend:</span>
                        
                        <!-- Events -->
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #274c43;"></div>
                            <span><i class="fas fa-calendar mr-1"></i>Events</span>
                        </div>
                        
                        <!-- Announcements -->
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #20c997;"></div>
                            <span><i class="fas fa-bullhorn mr-1"></i>Announcements</span>
                        </div>
                        
                        <!-- Priority indicators -->
                        <div class="legend-item">
                            <div class="legend-color priority-high" style="background-color: #dc3545;"></div>
                            <span>High Priority</span>
                        </div>
                        
                        <div class="legend-item">
                            <div class="legend-color priority-medium" style="background-color: #ffc107;"></div>
                            <span>Medium Priority</span>
                        </div>
                        
                        <div class="legend-item">
                            <div class="legend-color priority-low" style="background-color: #28a745;"></div>
                            <span>Low Priority</span>
                        </div>
                    </div>
                </div> --}}
                
                <div class="calendar-container">
                    <div class="calendar-tools">
                        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center">
                            <div class="my-2 mr-2 my-lg-0 d-flex justify-content-center">
                                <button class="btn btn-secondary btn-sm btn-custom mx-1" onclick="goToToday()">
                                    <i class="fas fa-home mr-1"></i>Today
                                </button>
                                <button class="btn btn-secondary btn-sm btn-custom mx-1" onclick="previousMonth()">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button class="btn btn-secondary btn-sm btn-custom mx-1" onclick="nextMonth()">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                            
                            <span class="calendar-heading" id="calendarHeading">January 2025</span>
                            
                            <div class="d-flex align-items-center">
                                <select class="form-control form-control-sm mr-2" id="filterType" onchange="filterItems()">
                                    <option value="all">Show All</option>
                                    <option value="events">Events Only</option>
                                    <option value="announcements">Announcements Only</option>
                                </select>
                                <button class="btn btn-info btn-sm btn-custom mx-1" onclick="refreshCalendar()">
                                    <i class="fas fa-sync-alt mr-1"></i>Refresh
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="month" id="calendarTable">
                            <thead>
                                <tr>
                                    <th>Sunday</th>
                                    <th>Monday</th>
                                    <th>Tuesday</th>
                                    <th>Wednesday</th>
                                    <th>Thursday</th>
                                    <th>Friday</th>
                                    <th>Saturday</th>
                                </tr>
                            </thead>
                            <tbody id="calendarBody">
                                <!-- Calendar days will be generated here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Item Details Modal -->
    <div class="modal fade" id="itemDetailsModal" tabindex="-1" role="dialog" aria-labelledby="itemDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header" id="itemDetailsModalHeader">
                    <h5 class="modal-title" id="itemDetailsModalLabel">
                        <i class="fas fa-info-circle mr-2"></i>Details
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="itemDetailsBody">
                    <!-- Item details will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Day Details Modal -->
    <div class="modal fade" id="dayDetailsModal" tabindex="-1" role="dialog" aria-labelledby="dayDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="dayDetailsModalLabel">
                        <i class="fas fa-calendar-day mr-2"></i>Day Details
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="dayDetailsBody">
                    <!-- Day details will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</br>

     {{--6 Batch Upload Section --}}
        <!-- Batch Upload Section -->
        <div class="row column1">
            <div class="col-md-12">
                <div class="white_shd full margin_bottom_30" style="background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    <div class="full graph_head" style="padding: 20px 20px 0 20px;">
                        <div class="heading1 margin_0">
                            <h2><i class="fas fa-upload text-primary"></i> Batch Upload Users</h2>
                            <small class="text-muted">Upload an Excel file to create multiple users at once</small>
                        </div>
                    </div>
                    <div class="full price_table padding_infor_info" style="padding: 20px;">
                        
                        <!-- Role Selection -->
                        <div class="row mb-4">
                            <div class="col-lg-12">
                                <div class="alert alert-primary">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <h6 class="mb-2"><i class="fas fa-users-cog"></i> Batch Role Assignment</h6>
                                            <p class="mb-0 small">Select the role to assign to all users in the upload</p>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="batchRole" class="form-label">Assign Role:</label>
                                            <select class="form-select" id="batchRole" onchange="updateTemplate()">
                                                <option value="student">👨‍🎓 Student</option>
                                                <option value="teacher">👩‍🏫 Teacher</option>
                                                <option value="admin">👨‍💼 Admin</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Area -->
                        <div class="row mb-4">
                            <div class="col-lg-8">
                                <div class="upload-area" id="uploadArea">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                    <h5>Drag & Drop Excel File Here</h5>
                                    <p class="text-muted">or click to browse files</p>
                                    <input type="file" id="fileInput" accept=".xlsx,.xls,.csv" style="display: none;">
                                    <div class="mt-3">
                                        <span class="badge bg-info">Supported: .xlsx, .xls, .csv</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="sample-template">
                                    <h6><i class="fas fa-download text-success"></i> Sample Template</h6>
                                    <p class="small text-muted mb-3">Download the template to see the required format</p>
                                    <button class="btn btn-success btn-sm w-100 mb-3" onclick="downloadTemplate()">
                                        <i class="fas fa-download"></i> Download Template
                                    </button>
                                    <div class="alert alert-info small">
                                        <strong>📋 Required columns:</strong><br>
                                        • <strong>id</strong> (will be used as password)<br>
                                        • <strong>name</strong> (full name)<br>
                                        • <strong>email</strong> (unique email address)<br><br>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle"></i> Role will be auto-assigned based on your selection above
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- File Info -->
                        <div id="fileInfo" class="alert alert-info" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-file-excel text-success"></i>
                                    <strong id="fileName"></strong>
                                    <span class="badge bg-secondary ms-2" id="fileSize"></span>
                                </div>
                                <button class="btn btn-sm btn-outline-danger" onclick="clearFile()">
                                    <i class="fas fa-times"></i> Remove
                                </button>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div id="progressContainer" style="display: none;">
                            <div class="progress mb-3">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                     role="progressbar" id="progressBar" style="width: 0%">
                                    <span id="progressText">0%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Data Preview -->
                        <div id="previewContainer" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5><i class="fas fa-eye text-info"></i> Data Preview</h5>
                                <div>
                                    <span class="badge bg-info me-2" id="totalRows">0 users</span>
                                    <button class="btn btn-primary" onclick="processUsers()" id="processBtn">
                                        <i class="fas fa-users"></i> Create Users
                                    </button>
                                </div>
                            </div>
                            
                            <div class="preview-table">
                                <table class="table table-striped table-hover" id="previewTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Password</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="previewBody">
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Results -->
                        <div id="resultsContainer" style="display: none;">
                            <div class="alert alert-success">
                                <h6><i class="fas fa-check-circle"></i> Batch Upload Complete!</h6>
                                <div class="row mt-3">
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <div class="h4 text-success" id="successCount">0</div>
                                            <small>Successful</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <div class="h4 text-danger" id="errorCount">0</div>
                                            <small>Errors</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <div class="h4 text-warning" id="duplicateCount">0</div>
                                            <small>Duplicates</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="text-center">
                                            <div class="h4 text-info" id="totalProcessed">0</div>
                                            <small>Total Processed</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    {{-- End of Batch Upload Section --}}
@endsection

@section('custom-js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
<script src="/template-admin/js/perfect-scrollbar.min.js"></script>
<script src="/template-admin/js/bootstrap-select.js"></script>
<script src="/template-admin/js/custom.js"></script>

<script>
    let currentDate = new Date();
    let events = [];
    let announcements = [];
    let currentFilter = 'all';

    // Initialize calendar when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        loadAllData();
        generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
        // Auto-refresh every 5 minutes
        setInterval(loadAllData, 300000);
    });

    // Load both events and announcements
    async function loadAllData() {
        try {
            await Promise.all([
                loadEvents(),
                loadAnnouncements()
            ]);
            generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
        } catch (error) {
            console.error('Error loading data:', error);
            showAlert('Error loading calendar data', 'danger');
        }
    }

    // Load events from database
    async function loadEvents() {
        try {
            const response = await fetch('/admin/events/data', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            if (response.ok) {
                const result = await response.json();
                if (result.success) {
                    events = Array.isArray(result.data) ? result.data.map(event => ({
                        id: event.id,
                        title: event.title || event.name,
                        description: event.description || '',
                        start_date: event.start_date,
                        end_date: event.end_date || event.start_date,
                        start_time: event.start_time || null,
                        end_time: event.end_time || null,
                        color: parseInt(event.color) || 1,
                        type: 'event',
                        priority: event.priority || 'medium',
                        created_at: event.created_at,
                        updated_at: event.updated_at
                    })) : [];
                    
                    console.log('Loaded events:', events.length);
                } else {
                    console.error('Failed to load events:', result.message);
                }
            }
        } catch (error) {
            console.error('Error loading events:', error);
            events = [];
        }
    }

    // Load announcements from database
    async function loadAnnouncements() {
        try {
            const response = await fetch('/admin/announcements/data', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            if (response.ok) {
                const result = await response.json();
                if (result.success) {
                    announcements = Array.isArray(result.data) ? result.data.map(announcement => ({
                        id: announcement.id,
                        title: announcement.title,
                        description: announcement.description || announcement.content || '',
                        start_date: announcement.date || announcement.created_at?.split('T')[0] || new Date().toISOString().split('T')[0],
                        end_date: announcement.end_date || announcement.date || announcement.created_at?.split('T')[0] || new Date().toISOString().split('T')[0],
                        start_time: null,
                        end_time: null,
                        color: parseInt(announcement.color) || 1,
                        type: 'announcement',
                        priority: announcement.priority || 'medium',
                        created_at: announcement.created_at,
                        updated_at: announcement.updated_at
                    })) : [];
                    
                    console.log('Loaded announcements:', announcements.length);
                } else {
                    console.error('Failed to load announcements:', result.message);
                }
            }
        } catch (error) {
            console.error('Error loading announcements:', error);
            announcements = [];
        }
    }

    // Get all items for a specific date
    function getItemsForDate(date) {
        const allItems = [...events, ...announcements];
        
        return allItems.filter(item => {
            // Apply filter
            if (currentFilter !== 'all') {
                if (currentFilter === 'events' && item.type !== 'event') return false;
                if (currentFilter === 'announcements' && item.type !== 'announcement') return false;
            }
            
            const itemStart = new Date(item.start_date);
            const itemEnd = new Date(item.end_date);
            const checkDate = new Date(date);
            
            // Normalize dates
            itemStart.setHours(0, 0, 0, 0);
            itemEnd.setHours(0, 0, 0, 0);
            checkDate.setHours(0, 0, 0, 0);
            
            return checkDate >= itemStart && checkDate <= itemEnd;
        }).sort((a, b) => {
            // Sort by priority then by type then by time
            const priorityOrder = { high: 0, medium: 1, low: 2 };
            if (priorityOrder[a.priority] !== priorityOrder[b.priority]) {
                return priorityOrder[a.priority] - priorityOrder[b.priority];
            }
            
            // Events before announcements
            if (a.type !== b.type) {
                return a.type === 'event' ? -1 : 1;
            }
            
            const timeA = a.start_time || '00:00';
            const timeB = b.start_time || '00:00';
            return timeA.localeCompare(timeB);
        });
    }

    // Generate calendar
    function generateCalendar(year, month) {
        const firstDay = new Date(year, month, 1);
        const lastDayOfMonth = new Date(year, month + 1, 0);
        const firstDayWeekday = firstDay.getDay();
        const daysInMonth = lastDayOfMonth.getDate();
        
        const calendarBody = document.getElementById('calendarBody');
        calendarBody.innerHTML = '';
        
        // Update heading
        document.getElementById('calendarHeading').textContent = 
            firstDay.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
        
        let date = 1;
        let nextMonthDate = 1;
        const today = new Date();
        
        // Generate 6 weeks
        for (let week = 0; week < 6; week++) {
            const row = document.createElement('tr');
            
            // Generate 7 days
            for (let day = 0; day < 7; day++) {
                const cell = document.createElement('td');
                const dayFieldWrapper = document.createElement('div');
                dayFieldWrapper.className = 'day-field-wrapper';
                
                const dayField = document.createElement('div');
                dayField.className = 'day-field';
                
                const itemsWrapper = document.createElement('div');
                itemsWrapper.className = 'items-wrapper';
                
                let cellDate;
                
                if (week === 0 && day < firstDayWeekday) {
                    // Previous month days
                    const prevMonth = month === 0 ? 11 : month - 1;
                    const prevYear = month === 0 ? year - 1 : year;
                    const daysInPrevMonth = new Date(prevYear, prevMonth + 1, 0).getDate();
                    const prevDate = daysInPrevMonth - firstDayWeekday + day + 1;
                    
                    dayField.textContent = prevDate;
                    cell.className = 'disabled';
                    cellDate = formatDate(prevYear, prevMonth, prevDate);
                } else if (date <= daysInMonth) {
                    // Current month days
                    dayField.textContent = date;
                    cellDate = formatDate(year, month, date);
                    
                    // Check if today
                    if (year === today.getFullYear() && 
                        month === today.getMonth() && 
                        date === today.getDate()) {
                        cell.className = 'today';
                    }
                    
                    date++;
                } else {
                    // Next month days
                    dayField.textContent = nextMonthDate;
                    cell.className = 'disabled';
                    const nextMonth = month === 11 ? 0 : month + 1;
                    const nextYear = month === 11 ? year + 1 : year;
                    cellDate = formatDate(nextYear, nextMonth, nextMonthDate);
                    nextMonthDate++;
                }
                
                cell.setAttribute('data-date', cellDate);
                
                dayFieldWrapper.appendChild(dayField);
                cell.appendChild(dayFieldWrapper);
                cell.appendChild(itemsWrapper);
                
                // Add items for this date
                renderItemsForDate(cellDate, itemsWrapper);
                
                row.appendChild(cell);
            }
            
            calendarBody.appendChild(row);
        }
    }

    // Render items for a specific date
    function renderItemsForDate(date, container) {
        const dayItems = getItemsForDate(date);
        const maxVisible = 3; // Maximum items to show before showing count
        
        dayItems.slice(0, maxVisible).forEach((item, index) => {
            const itemElement = document.createElement('div');
            
            // Determine CSS classes
            const typeClass = item.type;
            const colorClass = item.type === 'event' ? `event-${item.color || 1}` : `announcement-${item.color || 1}`;
            const priorityClass = item.priority ? `priority-${item.priority}` : '';
            
            // Determine if this is a multi-day item and its position
            const startDate = new Date(item.start_date);
            const endDate = new Date(item.end_date);
            const currentDate = new Date(date);
            
            let positionClass = 'item-single';
            if (startDate.getTime() !== endDate.getTime()) {
                if (currentDate.getTime() === startDate.getTime()) {
                    positionClass = 'item-start';
                } else if (currentDate.getTime() === endDate.getTime()) {
                    positionClass = 'item-end';
                } else {
                    positionClass = 'item-middle';
                }
                itemElement.classList.add('multiday');
            }
            
            itemElement.className = `calendar-item ${typeClass} ${colorClass} ${positionClass} ${priorityClass}`;
            
            // Display title with truncation
            const displayText = item.title || 'Untitled';
            itemElement.textContent = displayText;
            itemElement.setAttribute('data-item-id', item.id);
            itemElement.setAttribute('data-item-type', item.type);
            
            // Create tooltip
            const timeInfo = createTimeInfo(item);
            const dateInfo = createDateInfo(item);
            itemElement.title = `${displayText}${timeInfo}${dateInfo}\n${item.description || 'No description'}`;
            
            // Add click event
            itemElement.addEventListener('click', (e) => {
                e.stopPropagation();
                showItemDetails(item);
            });
            
            container.appendChild(itemElement);
        });
        
        // Show count if there are more items
        if (dayItems.length > maxVisible) {
            const moreElement = document.createElement('div');
            moreElement.className = 'calendar-item more-items';
            moreElement.textContent = `+${dayItems.length - maxVisible} more`;
            moreElement.addEventListener('click', (e) => {
                e.stopPropagation();
                showDayDetails(date, dayItems);
            });
            container.appendChild(moreElement);
        }
    }

    // Helper functions
    function formatDate(year, month, day) {
        return `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    }

    function createTimeInfo(item) {
        if (!item.start_time && !item.end_time) return '';
        const startTime = item.start_time || '';
        const endTime = item.end_time || '';
        return startTime && endTime ? `\nTime: ${startTime} - ${endTime}` : 
               startTime ? `\nTime: ${startTime}` : 
               endTime ? `\nEnd: ${endTime}` : '';
    }

    function createDateInfo(item) {
        const startDate = new Date(item.start_date);
        const endDate = new Date(item.end_date);
        
        if (startDate.getTime() === endDate.getTime()) return '';
        
        return `\nDuration: ${formatDisplayDate(item.start_date)} - ${formatDisplayDate(item.end_date)}`;
    }

    function formatDisplayDate(dateString) {
        if (!dateString) return 'Invalid Date';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', { 
            weekday: 'short',
            year: 'numeric', 
            month: 'short', 
            day: 'numeric' 
        });
    }

    function formatDisplayDateTime(dateTimeString) {
        if (!dateTimeString) return 'Invalid Date';
        const date = new Date(dateTimeString);
        return date.toLocaleDateString('en-US', { 
            year: 'numeric', 
            month: 'short', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    // Show item details in modal
    function showItemDetails(item) {
        const modalBody = document.getElementById('itemDetailsBody');
        const modalTitle = document.getElementById('itemDetailsModalLabel');
        const modalHeader = document.getElementById('itemDetailsModalHeader');
        
        // Update modal styling based on type
        const isEvent = item.type === 'event';
        const headerClass = isEvent ? 'bg-primary text-white' : 'bg-info text-white';
        modalHeader.className = `modal-header ${headerClass}`;
        
        // Update modal title
        const icon = isEvent ? 'fa-calendar' : 'fa-bullhorn';
        const typeText = isEvent ? 'Event' : 'Announcement';
        modalTitle.innerHTML = `<i class="fas ${icon} mr-2"></i>${typeText} Details`;
        
        // Format content
        const isMultiDay = item.start_date !== item.end_date;
        const hasTime = item.start_time || item.end_time;
        
        let dateTimeInfo = '';
        if (isMultiDay) {
            dateTimeInfo = `${formatDisplayDate(item.start_date)} - ${formatDisplayDate(item.end_date)}`;
        } else {
            dateTimeInfo = formatDisplayDate(item.start_date);
        }
        
        if (hasTime) {
            const timeStr = item.start_time ? 
                (item.end_time ? `${item.start_time} - ${item.end_time}` : item.start_time) :
                item.end_time;
            dateTimeInfo += ` • ${timeStr}`;
        }
        
        const priorityColors = {
            high: 'danger',
            medium: 'warning', 
            low: 'success'
        };
        
        const priorityColor = priorityColors[item.priority] || 'secondary';
        const typeColor = item.type === 'event' ? 'primary' : 'info';
        
        modalBody.innerHTML = `
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h4 class="card-title mb-0">${item.title}</h4>
                        <div>
                            <span class="badge badge-${typeColor} badge-type mr-1">${typeText}</span>
                            <span class="badge badge-${priorityColor} badge-type">${item.priority || 'Normal'}</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-calendar-alt mr-2"></i>Schedule
                        </h6>
                        <p class="mb-0">${dateTimeInfo}</p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-align-left mr-2"></i>Description
                        </h6>
                        <p class="mb-0">${item.description || '<em class="text-muted">No description provided</em>'}</p>
                    </div>
                    
                    ${item.created_at ? `
                    <div class="text-muted small">
                        <i class="fas fa-clock mr-1"></i>
                        Created: ${formatDisplayDateTime(item.created_at)}
                    </div>
                    ` : ''}
                </div>
            </div>
        `;
        
        $('#itemDetailsModal').modal('show');
    }

    // Show all items for a specific day
    function showDayDetails(date, items) {
        const modalBody = document.getElementById('dayDetailsBody');
        const modalTitle = document.getElementById('dayDetailsModalLabel');
        
        modalTitle.innerHTML = `<i class="fas fa-calendar-day mr-2"></i>Items for ${formatDisplayDate(date)}`;
        
        let content = '';
        
        // Group items by type
        const eventItems = items.filter(item => item.type === 'event');
        const announcementItems = items.filter(item => item.type === 'announcement');
        
        if (eventItems.length > 0) {
            content += `
                <div class="mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-calendar mr-2"></i>Events (${eventItems.length})
                    </h5>
                    <div class="list-group">
            `;
            
            eventItems.forEach(item => {
                const priorityColors = { high: 'danger', medium: 'warning', low: 'success' };
                const priorityColor = priorityColors[item.priority] || 'secondary';
                const timeInfo = createTimeInfo(item);
                
                content += `
                    <div class="list-group-item list-group-item-action" onclick="showItemDetails(${JSON.stringify(item).replace(/"/g, '&quot;')})">
                        <div class="d-flex w-100 justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar mr-2 text-primary"></i>
                                <h6 class="mb-1">${item.title}</h6>
                            </div>
                            <span class="badge badge-${priorityColor} priority-badge">${item.priority || 'normal'}</span>
                        </div>
                        <p class="mb-1 text-muted">${item.description || 'No description'}</p>
                        <small class="text-muted">${timeInfo || 'All day'}</small>
                    </div>
                `;
            });
            
            content += '</div></div>';
        }
        
        if (announcementItems.length > 0) {
            content += `
                <div class="mb-4">
                    <h5 class="text-info mb-3">
                        <i class="fas fa-bullhorn mr-2"></i>Announcements (${announcementItems.length})
                    </h5>
                    <div class="list-group">
            `;
            
            announcementItems.forEach(item => {
                const priorityColors = { high: 'danger', medium: 'warning', low: 'success' };
                const priorityColor = priorityColors[item.priority] || 'secondary';
                
                content += `
                    <div class="list-group-item list-group-item-action" onclick="showItemDetails(${JSON.stringify(item).replace(/"/g, '&quot;')})">
                        <div class="d-flex w-100 justify-content-between">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-bullhorn mr-2 text-info"></i>
                                <h6 class="mb-1">${item.title}</h6>
                            </div>
                            <span class="badge badge-${priorityColor} priority-badge">${item.priority || 'normal'}</span>
                        </div>
                        <p class="mb-1 text-muted">${item.description || 'No description'}</p>
                        <small class="text-muted">Posted: ${formatDisplayDate(item.start_date)}</small>
                    </div>
                `;
            });
            
            content += '</div></div>';
        }
        
        if (items.length === 0) {
            content = '<div class="text-center text-muted"><i class="fas fa-calendar-times fa-3x mb-3"></i><p>No items scheduled for this day</p></div>';
        }
        
        modalBody.innerHTML = content;
        $('#dayDetailsModal').modal('show');
    }

    // Navigation functions
    function previousMonth() {
        currentDate.setMonth(currentDate.getMonth() - 1);
        generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
    }

    function nextMonth() {
        currentDate.setMonth(currentDate.getMonth() + 1);
        generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
    }

    function goToToday() {
        currentDate = new Date();
        generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
    }

    function refreshCalendar() {
        showAlert('Refreshing calendar...', 'info');
        loadAllData();
    }

    // Filter functionality
    function filterItems() {
        const filterSelect = document.getElementById('filterType');
        currentFilter = filterSelect.value;
        generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
    }

    // Alert system
    function showAlert(message, type) {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.alert-custom');
        existingAlerts.forEach(alert => alert.remove());
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show alert-custom`;
        
        const icon = type === 'success' ? 'check-circle' : 
                     type === 'danger' ? 'exclamation-triangle' : 
                     type === 'warning' ? 'exclamation-circle' : 'info-circle';
        
        alertDiv.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-${icon} mr-2"></i>
                <span>${message}</span>
            </div>
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        `;
        
        document.body.appendChild(alertDiv);
        
        // Auto dismiss after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                $(alertDiv).alert('close');
            }
        }, 5000);
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey || e.metaKey) {
            switch(e.key) {
                case 'r':
                    e.preventDefault();
                    refreshCalendar();
                    break;
                case 't':
                    e.preventDefault();
                    goToToday();
                    break;
            }
        }
        
        if (e.key === 'Escape') {
            $('.modal.show').modal('hide');
        }
        
        // Arrow key navigation
        if (!$('.modal').hasClass('show')) {
            if (e.key === 'ArrowLeft') {
                previousMonth();
            } else if (e.key === 'ArrowRight') {
                nextMonth();
            }
        }
    });

    // Export functions for global access
    window.previousMonth = previousMonth;
    window.nextMonth = nextMonth;
    window.goToToday = goToToday;
    window.refreshCalendar = refreshCalendar;
    window.filterItems = filterItems;
    window.showItemDetails = showItemDetails;
    window.showDayDetails = showDayDetails;

    // Debug helpers
    window.debugData = function() {
        console.log('Current data:', {
            events: events,
            announcements: announcements,
            currentFilter: currentFilter,
            currentDate: currentDate
        });
        console.log(`Total items: Events (${events.length}), Announcements (${announcements.length})`);
    };

    // Initialize console messages
    console.log('📅 Dashboard Calendar loaded successfully!');
    console.log('Available commands:');
    console.log('- debugData() - View all loaded data');
    console.log('- refreshCalendar() - Manually refresh data');
    console.log('- Ctrl+R - Refresh calendar');
    console.log('- Ctrl+T - Go to today');
    console.log('- Arrow keys - Navigate months');
    console.log('- ESC - Close modals');

</script>

{{-- Content Management Script --}}
<script>
// Keep Content Management menu open when on dashboard page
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

<script>
<<<<<<< HEAD


        let uploadedData = [];
        let processedUsers = [];

        // File upload handling
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');

        uploadArea.addEventListener('click', () => fileInput.click());
        uploadArea.addEventListener('dragover', handleDragOver);
        uploadArea.addEventListener('dragleave', handleDragLeave);
        uploadArea.addEventListener('drop', handleDrop);
        fileInput.addEventListener('change', handleFileSelect);

        function handleDragOver(e) {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        }

        function handleDragLeave(e) {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
        }

        function handleDrop(e) {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                processFile(files[0]);
            }
        }

        function handleFileSelect(e) {
            const file = e.target.files[0];
            if (file) {
                processFile(file);
            }
        }

        function processFile(file) {
            // Validate file type
            const allowedTypes = [
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.ms-excel',
                'text/csv'
            ];
            
            if (!allowedTypes.includes(file.type) && !file.name.match(/\.(xlsx|xls|csv)$/i)) {
                alert('Please select a valid Excel or CSV file (.xlsx, .xls, .csv)');
                return;
            }

            // Show file info
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('fileSize').textContent = formatFileSize(file.size);
            document.getElementById('fileInfo').style.display = 'block';

            // Show progress
            showProgress(0, 'Reading file...');

            // Read file
            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    const data = new Uint8Array(e.target.result);
                    const workbook = XLSX.read(data, { type: 'array' });
                    const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
                    const jsonData = XLSX.utils.sheet_to_json(firstSheet);
                    
                    if (jsonData.length === 0) {
                        throw new Error('No data found in the file');
                    }

                    uploadedData = jsonData;
                    showProgress(100, 'File processed successfully!');
                    setTimeout(() => {
                        hideProgress();
                        displayPreview();
                    }, 1000);

                } catch (error) {
                    hideProgress();
                    alert('Error reading file: ' + error.message);
                }
            };
            reader.readAsArrayBuffer(file);
        }

        function displayPreview() {
            const tbody = document.getElementById('previewBody');
            tbody.innerHTML = '';
            const selectedRole = document.getElementById('batchRole').value;

            uploadedData.forEach((row, index) => {
                const tr = document.createElement('tr');
                const status = validateRow(row);
                
                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td><strong class="text-primary">${row.id || 'N/A'}</strong></td>
                    <td>${row.name || ''}</td>
                    <td>${row.email || ''}</td>
                    <td><span class="badge ${getRoleBadgeClass(selectedRole)}">${selectedRole.charAt(0).toUpperCase() + selectedRole.slice(1)}</span></td>
                    <td><span class="badge bg-info">${row.id ? row.id : 'N/A'}</span></td>
                    <td><span class="badge ${status.valid ? 'bg-success' : 'bg-danger'}">${status.message}</span></td>
                `;
                tbody.appendChild(tr);
            });

            document.getElementById('totalRows').textContent = `${uploadedData.length} ${selectedRole}s`;
            document.getElementById('previewContainer').style.display = 'block';
        }

        function validateRow(row) {
            if (!row.id || !row.name || !row.email) {
                return { valid: false, message: 'Missing required fields (id, name, email)' };
            }
            if (!isValidEmail(row.email)) {
                return { valid: false, message: 'Invalid email format' };
            }
            if (typeof row.id !== 'string' && typeof row.id !== 'number') {
                return { valid: false, message: 'Invalid ID format' };
            }
            return { valid: true, message: 'Valid' };
        }

        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function getRoleBadgeClass(role) {
            if (!role) return 'bg-secondary';
            switch(role.toLowerCase()) {
                case 'admin': return 'bg-danger';
                case 'teacher': return 'bg-warning';
                case 'student': return 'bg-info';
                default: return 'bg-secondary';
            }
        }

        function processUsers() {
            showProgress(0, 'Processing users...');
            let processed = 0;
            let successful = 0;
            let errors = 0;
            let duplicates = 0;

            // Simulate processing (in real implementation, this would be server-side)
            const total = uploadedData.length;
            const interval = setInterval(() => {
                if (processed < total) {
                    const row = uploadedData[processed];
                    const validation = validateRow(row);
                    
                    if (validation.valid) {
                        // Simulate random success/error for demo
                        const random = Math.random();
                        if (random < 0.8) {
                            successful++;
                        } else if (random < 0.9) {
                            duplicates++;
                        } else {
                            errors++;
                        }
                    } else {
                        errors++;
                    }
                    
                    processed++;
                    const progress = (processed / total) * 100;
                    showProgress(progress, `Processing user ${processed} of ${total}...`);
                } else {
                    clearInterval(interval);
                    showProgress(100, 'All users processed!');
                    setTimeout(() => {
                        hideProgress();
                        showResults(successful, errors, duplicates, total);
                    }, 1000);
                }
            }, 100);
        }

        function showResults(successful, errors, duplicates, total) {
            document.getElementById('successCount').textContent = successful;
            document.getElementById('errorCount').textContent = errors;
            document.getElementById('duplicateCount').textContent = duplicates;
            document.getElementById('totalProcessed').textContent = total;
            document.getElementById('resultsContainer').style.display = 'block';
            document.getElementById('previewContainer').style.display = 'none';
        }

        function showProgress(percent, message) {
            document.getElementById('progressContainer').style.display = 'block';
            document.getElementById('progressBar').style.width = percent + '%';
            document.getElementById('progressText').textContent = message;
        }

        function hideProgress() {
            document.getElementById('progressContainer').style.display = 'none';
        }

        function clearFile() {
            fileInput.value = '';
            uploadedData = [];
            document.getElementById('fileInfo').style.display = 'none';
            document.getElementById('previewContainer').style.display = 'none';
            document.getElementById('resultsContainer').style.display = 'none';
            hideProgress();
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function downloadTemplate() {
            const selectedRole = document.getElementById('batchRole').value;
            
            // Create sample data based on selected role
            let templateData = [];
            
            if (selectedRole === 'student') {
                templateData = [
                    { id: '2024001', name: 'John Doe', email: 'john.doe@student.edu' },
                    { id: '2024002', name: 'Jane Smith', email: 'jane.smith@student.edu' },
                    { id: '2024003', name: 'Mike Johnson', email: 'mike.johnson@student.edu' }
                ];
            } else if (selectedRole === 'teacher') {
                templateData = [
                    { id: 'TCH001', name: 'Dr. Sarah Wilson', email: 'sarah.wilson@school.edu' },
                    { id: 'TCH002', name: 'Prof. David Brown', email: 'david.brown@school.edu' },
                    { id: 'TCH003', name: 'Ms. Emily Davis', email: 'emily.davis@school.edu' }
                ];
            } else {
                templateData = [
                    { id: 'ADM001', name: 'Admin User', email: 'admin@school.edu' },
                    { id: 'ADM002', name: 'System Admin', email: 'system.admin@school.edu' }
                ];
            }

            // Create workbook
            const ws = XLSX.utils.json_to_sheet(templateData);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, `${selectedRole.charAt(0).toUpperCase() + selectedRole.slice(1)}s`);

            // Download with role-specific filename
            XLSX.writeFile(wb, `${selectedRole}s_template.xlsx`);
        }

        function updateTemplate() {
            const selectedRole = document.getElementById('batchRole').value;
            // Update the preview if data is already loaded
            if (uploadedData.length > 0) {
                displayPreview();
            }
        }


    </script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
     {{-- End of the Batch upload --}}

=======
(function () {
  // Map heading text (or fragment) -> tooltip text
  const targets = [
    { label: 'Users', text: 'This section displays registered users and their activity.' },
    { label: 'Upcoming Events and Announcements', text: 'This section highlights important announcements and upcoming events.' }
  ];

  // Normalize text: collapse whitespace & trim
  function normalize(s) { return (s || '').replace(/\s+/g, ' ').trim(); }

  // Candidate selectors to search; extend if your titles are in other tags/classes
  const headerCandidates = Array.from(document.querySelectorAll('h1,h2,h3,.card-title,.panel-title,.box-title'));

  headerCandidates.forEach(h => {
    const hText = normalize(h.textContent);
    targets.forEach(t => {
      if (!t.label) return;
      if (hText.includes(t.label)) attachInfo(h, t.text);
    });
  });

  function attachInfo(headerEl, tooltipText) {
    // Avoid duplicate icons
    if (headerEl.querySelector('.__info-icon')) return;

    // Ensure header can contain absolutely-positioned child
    const computed = window.getComputedStyle(headerEl);
    if (computed.position === 'static') {
      headerEl.style.position = 'relative'; // safe, non-layout-changing
    }

    // Create icon button
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = '__info-icon';
    btn.setAttribute('aria-label', 'More info');
    btn.setAttribute('title', 'More information');
    // minimal inline styles so nothing else required
    btn.style.cssText = [
      'position:absolute',
      'right:0.5rem',
      'top:50%',
      'transform:translateY(-50%)',
      'width:20px',
      'height:20px',
      'line-height:1',
      'border-radius:50%',
      'border:0',
      'background:#e6eef6',
      'color:#0f172a',
      'font-size:12px',
      'display:flex',
      'align-items:center',
      'justify-content:center',
      'cursor:default',
      'padding:0',
      'z-index:50'
    ].join(';');

    btn.innerText = 'i';

    // Tooltip (placed as a child of header so it visually stays inside the box)
    const tip = document.createElement('div');
    tip.className = '__info-tooltip';
    tip.setAttribute('role', 'tooltip');
    tip.style.cssText = [
      'position:absolute',
      'right:0',
      'top:calc(100% + 8px)',
      'display:none',
      'z-index:60',
      'background:rgba(17,24,39,0.95)', // dark background
      'color:#fff',
      'padding:8px',
      'border-radius:6px',
      'font-size:13px',
      'max-width:260px',
      'box-shadow:0 6px 18px rgba(0,0,0,0.15)'
    ].join(';');
    tip.textContent = tooltipText;

    headerEl.appendChild(btn);
    headerEl.appendChild(tip);

    // show/hide helpers
    function show() { tip.style.display = 'block'; }
    function hide() { tip.style.display = 'none'; }

    // Pointer & keyboard interactions
    btn.addEventListener('pointerenter', show);
    btn.addEventListener('pointerleave', hide);
    tip.addEventListener('pointerenter', show);
    tip.addEventListener('pointerleave', hide);

    btn.addEventListener('focus', show);
    btn.addEventListener('blur', hide);

    // Touch / click: toggle on pointerdown; click outside closes
    btn.addEventListener('pointerdown', (e) => {
      e.stopPropagation();
      tip.style.display = (tip.style.display === 'block') ? 'none' : 'block';
    });

    document.addEventListener('pointerdown', (ev) => {
      if (!ev.target.closest('.__info-icon') && !ev.target.closest('.__info-tooltip')) {
        hide();
      }
    });

    // Keep tooltip position OK if header moves (optional)
    // (header is usually static; uncomment if your layout changes after load)
    // window.addEventListener('resize', () => { hide(); });
    // window.addEventListener('scroll', () => { hide(); });
  }

  // If your titles are not standard h2/h3 etc, add their selectors or edit the `targets` labels.
})();
</script>


>>>>>>> c82047603aeedf614467e34a816f6aa72bb9bf9c
@endsection