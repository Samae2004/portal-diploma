@extends('pages.admin.layout')

@section('content')
<div class="row column_title">
    <div class="col-md-12">
        <div class="page_title">
            <h2>Admin Dashboard</h2>
        </div>
    </div>
</div>


{{--1 Page Title --}}
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
                
                <h2>User Management</h2>
            </div>
        </div>
    </div>
    {{-- end of Title --}}
    

    
    {{--2 Dashboard Stats --}}
    <div class="row column1">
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
        <div class="col-md-6 col-lg-3">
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
        </div>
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
    {{-- End of Dashboard Stats --}}

<div class="row">
    <!-- Calendar Section -->
    <div class="col-md-12">
        <div class="white_shd full margin_bottom_30">
            <div class="full graph_head">
                <div class="heading1 margin_0">
                    <h2>Events & Announcements Calendar</h2>
                </div>
            </div>
            <div class="full price_table padding_infor_info">
                <div class="calendar-container">
                    @include('pages.admin.partials.calendar', [
                        'events' => $events,
                        'announcements' => $announcements,
                        'currentMonth' => $currentMonth,
                        'currentYear' => $currentYear
                    ])
                </div>
            </div>
        </div>
    </div>

</div>





@endsection

@push('custom-css')
<style>
.calendar-container {
    max-width: 100%;
}

.upcoming-events .event-item,
.upcoming-announcements .announcement-item {
    border-left: 4px solid;
    border-radius: 4px;
    background-color: #f8f9fa;
}

.cursor-pointer {
    cursor: pointer;
}

.border-left-Green { border-left-color: #28a745 !important; }
.border-left-Blue { border-left-color: #007bff !important; }
.border-left-Purple { border-left-color: #6f42c1 !important; }
.border-left-Red { border-left-color: #dc3545 !important; }
.border-left-Yellow { border-left-color: #ffc107 !important; }
.border-left-Gray { border-left-color: #6c757d !important; }
.border-left-Default { border-left-color: #6c757d !important; }


</style>
@endpush

@push('custom-js')
<script>
$(document).ready(function() {
    // Attach click handlers for viewed counts
    $(document).on('click', '.clickable-viewed', function(e) {
        e.stopPropagation();
        var $this = $(this);
        var announcementId = $this.data('announcement-id');
        var eventId = $this.data('event-id');
        
        if (announcementId) {
            // Get announcement data from the parent div
            var $parent = $this.closest('.announcement');
            var title = $parent.attr('title').split(' - ')[0];
            var description = $parent.attr('title').split(' - ')[1] || '';
            var color = $parent.attr('class').match(/announcement-(\d+)/)[1];
            
            showAnnouncementDetails(announcementId, title, description, '', '', '', '', color);
        } else if (eventId) {
            // Get event data from the parent div
            var $parent = $this.closest('.event');
            var title = $parent.attr('title').split(' - ')[0];
            var description = $parent.attr('title').split(' - ')[1] || '';
            var color = $parent.attr('class').match(/event-(\d+)/)[1];
            
            showEventDetails(eventId, title, description, '', '', '', '', color);
        }
        
        return false;
    });
});

function showEventDetails(id, title, description, startDate, endDate, startTime, endTime, color) {
    const colorNames = {1: 'Green', 2: 'Blue', 3: 'Purple', 4: 'Red', 5: 'Yellow', 6: 'Gray'};
    const colorName = colorNames[color] || 'Default';

    // Format dates
    const startDateObj = new Date(startDate);
    const endDateObj = new Date(endDate);
    const isMultiDay = startDate !== endDate;

    let dateTimeInfo = '';
    if (isMultiDay) {
        dateTimeInfo = `${startDateObj.toLocaleDateString('en-US', { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })} - ${endDateObj.toLocaleDateString('en-US', { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}`;
    } else {
        dateTimeInfo = startDateObj.toLocaleDateString('en-US', { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' });
    }

    // Add time if available
    if (startTime || endTime) {
        const timeStr = startTime ?
            (endTime ? `${startTime} - ${endTime}` : startTime) :
            endTime;
        dateTimeInfo += ` • ${timeStr}`;
    }

    // Fetch student clicks
    fetch(`/admin/events/${id}/clicks`, {
        credentials: 'same-origin',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
        .then(response => response.json())
        .then(data => {
            let studentsHtml = '<p class="text-muted">No students have clicked this event yet.</p>';
            if (data.students && data.students.length > 0) {
                studentsHtml = `
                    <div class="list-group">
                        ${data.students.map(student => `
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>${student.name}</strong>
                                    <br><small class="text-muted">${student.email}</small>
                                </div>
                                <small class="text-muted">${new Date(student.clicked_at).toLocaleString()}</small>
                            </div>
                        `).join('')}
                    </div>
                `;
            }

            const modalBody = document.getElementById('eventDetailsBody');
            modalBody.innerHTML = `
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h4 class="card-title mb-0">${title}</h4>
                            <span class="badge badge-${colorName.toLowerCase()} px-3 py-2">${colorName}</span>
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
                            <p class="mb-0">${description || '<em class="text-muted">No description provided</em>'}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-2">
                                <i class="fas fa-users mr-2"></i>Students Who Clicked (${data.students ? data.students.length : 0})
                            </h6>
                            ${studentsHtml}
                        </div>
                    </div>
                </div>
            `;

            $('#eventDetailsModal').modal('show');
        })
        .catch(error => {
            console.error('Error fetching student clicks:', error);
            // Show modal without student data
            const modalBody = document.getElementById('eventDetailsBody');
            modalBody.innerHTML = `
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h4 class="card-title mb-0">${title}</h4>
                            <span class="badge badge-${colorName.toLowerCase()} px-3 py-2">${colorName}</span>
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
                    <p class="mb-0">${description || '<em class="text-muted">No description provided</em>'}</p>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Unable to load student click data.
                </div>
            </div>
        </div>
    `;

            $('#eventDetailsModal').modal('show');
        });
}

function showAnnouncementDetails(id, title, description, startDate, endDate, startTime, endTime, color) {
    const colorNames = {1: 'Green', 2: 'Blue', 3: 'Purple', 4: 'Red', 5: 'Yellow', 6: 'Gray'};
    const colorName = colorNames[color] || 'Default';

    // Format dates
    const startDateObj = new Date(startDate);
    const endDateObj = new Date(endDate);
    const isMultiDay = startDate !== endDate;

    let dateTimeInfo = '';
    if (isMultiDay) {
        dateTimeInfo = `${startDateObj.toLocaleDateString('en-US', { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })} - ${endDateObj.toLocaleDateString('en-US', { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}`;
    } else {
        dateTimeInfo = startDateObj.toLocaleDateString('en-US', { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' });
    }

    // Add time if available
    if (startTime || endTime) {
        const timeStr = startTime ?
            (endTime ? `${startTime} - ${endTime}` : startTime) :
            endTime;
        dateTimeInfo += ` • ${timeStr}`;
    }

    // Fetch student clicks
    fetch(`/admin/announcements/${id}/clicks`, {
        credentials: 'same-origin',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
        .then(response => response.json())
        .then(data => {
            let studentsHtml = '<p class="text-muted">No students have clicked this announcement yet.</p>';
            if (data.students && data.students.length > 0) {
                studentsHtml = `
                    <div class="list-group">
                        ${data.students.map(student => `
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>${student.name}</strong>
                                    <br><small class="text-muted">${student.email}</small>
                                </div>
                                <small class="text-muted">${new Date(student.clicked_at).toLocaleString()}</small>
                            </div>
                        `).join('')}
                    </div>
                `;
            }

            const modalBody = document.getElementById('announcementDetailsBody');
            modalBody.innerHTML = `
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h4 class="card-title mb-0">${title}</h4>
                            <span class="badge badge-${colorName.toLowerCase()} px-3 py-2">${colorName}</span>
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
                            <p class="mb-0">${description || '<em class="text-muted">No description provided</em>'}</p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-2">
                                <i class="fas fa-users mr-2"></i>Students Who Clicked (${data.students ? data.students.length : 0})
                            </h6>
                            ${studentsHtml}
                        </div>
                    </div>
                </div>
            `;

            $('#announcementDetailsModal').modal('show');
        })
        .catch(error => {
            console.error('Error fetching student clicks:', error);
            // Show modal without student data
            const modalBody = document.getElementById('announcementDetailsBody');
            modalBody.innerHTML = `
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h4 class="card-title mb-0">${title}</h4>
                            <span class="badge badge-${colorName.toLowerCase()} px-3 py-2">${colorName}</span>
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
                            <p class="mb-0">${description || '<em class="text-muted">No description provided</em>'}</p>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle mr-2"></i>Unable to load student click data.
                        </div>
                    </div>
                </div>
            `;

            $('#announcementDetailsModal').modal('show');
        });
}
</script>
@endpush
